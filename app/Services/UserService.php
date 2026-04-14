<?php

namespace App\Services;

use App\Enums\SystemSettingEnum;
use App\Enums\User\UserStatus;
use App\Enums\User\UserTypeEnum;
use App\Models\User;
use App\Notifications\ResetPasswordOTP;
use App\Repositories\UserRepository;
use Exception;
use Firebase\JWT\JWT;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Nette\Schema\ValidationException;

class UserService extends BaseService
{
    /**
     * @var SystemSettingService $systemSettingService
     */
    private SystemSettingService $systemSettingService;

    /**
     * Constructor
     *
     * @param UserRepository $baseRepository
     * @param SystemSettingService $systemSettingService
     */
    public function __construct(UserRepository $baseRepository, SystemSettingService $systemSettingService)
    {
        parent::__construct($baseRepository);
        $this->systemSettingService = $systemSettingService;
    }

    /**
     * Attempt Login for API authentication
     *
     * @param $data
     * @return mixed
     * @throws AuthenticationException
     */
    public function attemptLogin($data): mixed
    {
        if ( ! Auth::attempt($data)) {
            throw new AuthenticationException('Login Failed, Email or Password is incorrect');
        }

        $user = $this->firstWhere([
            ['email', '=', $data['email']],
        ]);

        return $this->generateAuthToken($user);
    }

    /**
     * Generate Auth Token
     *
     * @param Model $user
     * @return string
     * @throws AuthenticationException
     */
    public function generateAuthToken(Model $user): string
    {
        // Revoke old tokens
        //        $user->tokens()->delete();

        if (UserStatus::ACTIVE !== $user->status) {
            throw new AuthenticationException('Your account has been disabled, Please contact support');
        }

        activity()->causedBy($user)->log('Logged In');

        return $user->createToken('default')->plainTextToken;
    }

    /**
     * Register a new user from Social Accounts
     *
     * @param array $data
     * @return string
     * @throws GuzzleException
     * @throws ConnectionException
     * @throws Exception
     */
    public function socialLogin(array $data): string
    {
        $client = new Client();
        if ('google' === $data['medium']) {
            $response = $client->get("https://www.googleapis.com/oauth2/v3/userinfo?access_token={$data['token']}");
            $resData = json_decode($response->getBody(), true);
        } elseif ('apple' === $data['medium']) {
            $appleLoginConfig = $this->systemSettingService->firstWhere(['key' => SystemSettingEnum::APPLE_LOGIN_CONFIG])?->value;
            $appleLoginConfig = json_decode($appleLoginConfig, true);
            $teamId = @$appleLoginConfig['team_id'];
            $keyId = @$appleLoginConfig['key'];
            $sub = @$appleLoginConfig['client_id'];
            $aud = 'https://appleid.apple.com';
            $iat = strtotime('now');
            $exp = strtotime('+60days');
            $filePath = storage_path('app/public/' . $appleLoginConfig['service_file']);

            // Verify file exists
            if ( ! file_exists($filePath)) {
                throw new Exception("Apple key file not found: {$filePath}");
            }

            $keyContent = file_get_contents($filePath);
            $token = JWT::encode([
                'iss' => $teamId,
                'iat' => $iat,
                'exp' => $exp,
                'aud' => $aud,
                'sub' => $sub,
            ], $keyContent, 'ES256', $keyId);

            $redirect_uri = $appleLoginConfig['redirect_url'] ?? 'www.example.com/apple-callback';

            $res = Http::asForm()->post('https://appleid.apple.com/auth/token', [
                'grant_type' => 'authorization_code',
                'code' => $data['token'],
                'redirect_uri' => $redirect_uri,
                'client_id' => $sub,
                'client_secret' => $token,
            ]);

            $claims = explode('.', $res['id_token'])[1];
            $resData = json_decode(base64_decode($claims), true);
        } else {
            throw new Exception('Unsupported medium');
        }
        // Ensure email is present in the response
        if (empty($resData['email'])) {
            throw new InvalidArgumentException('Unable to retrieve user email');
        }

        // Fetch or create the user
        $user = $this->firstWhere(['email' => $resData['email']]);

        if ( ! $user) {
            $user = $this->create([
                'name' => implode('@', explode('@', $resData['email'], -1)),
                'email' => $resData['email'],
                'password' => Hash::make(Str::random(10)),
                'user_type' => UserTypeEnum::CUSTOMER,
                'status' => UserStatus::ACTIVE,
            ]);
        }

        return $this->generateAuthToken($user);
    }

    /**
     * Update User Data
     *
     * @param $data
     * @param $userId
     * @return Model|null
     */
    public function updateUser($data, $userId): ?Model
    {
        $user = $this->findOrFail($userId);
        $oldImagePath = "";

        if (empty($data['name'])) {
            unset($data['name']);
        }
        if (empty($data['email'])) {
            unset($data['email']);
        }
        if (empty($data['phone'])) {
            unset($data['phone']);
        }
        if (empty($data['fcm_token'])) {
            unset($data['fcm_token']);
        }
        if (empty($data['country_id'])) {
            unset($data['country_id'], $data['city_id']);
        }
        if ( ! empty($data['image'])) {
            $data['profile_picture'] = Storage::disk('public')->put(User::PROFILE_PICTURE_STORAGE_DIRECTORY, $data['image']);
            unset($data['image']);
            $oldImagePath = $user->profile_picture;
        } else {
            unset($data['profile_picture'], $data['image']);
        }

        $user = $this->update($user->id, $data);

        if ($oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
            Storage::disk('public')->delete($oldImagePath);
        }
        return $user;
    }

    /**
     * Generate Otp and Send it to user
     *
     * @param array $data
     * @return void
     */
    public function forgotPassword(array $data): void
    {
        $user = $this->firstWhere(['email' => $data['email']]);
        // $token = ('local' === config('app.env')) ? 123456 : rand(100000, 999999);
        $token = rand(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(['email' => $data['email']], [
            'token' => $token,
            'created_at' => now(),
        ]);

        Notification::send($user, new ResetPasswordOTP($token));
    }

    /**
     * Verify OTP
     *
     * @param array $data
     * @return void
     */
    public function verifyToken(array $data): void
    {
        if ( ! DB::table('password_reset_tokens')
            ->where('token', $data['token'])
            ->where('email', $data['email'])->exists()) {
            throw new ValidationException('Invalid OTP, Please try again.');
        }
    }

    /**
     * Validate OTP and Reset Password
     *
     * @param array $data
     * @return void
     * @throws Exception
     */
    public function resetPassword(array $data): void
    {
        if ( ! DB::table('password_reset_tokens')
            ->where('token', $data['token'])
            ->where('email', $data['email'])->exists()) {
            throw new ValidationException('OTP mismatch, Please try again.');
        }
        try {
            DB::beginTransaction();
            $this->updateWhere(['email' => $data['email']], ['password' => Hash::make($data['password'])]);
            DB::table('password_reset_tokens')->where('email', $data['email'])->delete();
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
