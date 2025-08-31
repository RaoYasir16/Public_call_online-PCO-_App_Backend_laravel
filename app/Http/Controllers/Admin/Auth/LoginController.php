<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Auth\LoginRequest;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating admins for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
    }


    /**
     * Show the application's login form.
     *
     * @return View
     */
    public function showLoginForm(): View
    {
        return view('admin.auth.login');
    }

    /**
     * Handle a login request to the application.
     *
     * @param LoginRequest $request
     * @return RedirectResponse
     *
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');
        $admin = Admin::query()->where('email', $credentials['email'])->first();

        $errors = [];

        // Check if email exists
        if ( ! $admin) {
            $errors['email'] = 'The provided email does not exist.';
        }

        // Check if password is correct (only if email exists)
        if ($admin && ! Hash::check($credentials['password'], $admin->password)) {
            $errors['password'] = 'The provided password is incorrect.';
        }

        // If there are errors, redirect back with them
        if ( ! empty($errors)) {
            return redirect()->back()->withInput()->withErrors($errors);
        }

        // Attempt to log in the admin
        if (Auth::guard('admin')->loginUsingId($admin->id, $remember)) {
            return redirect()->route('admin.dashboard')->with('success', 'Welcome back! You have been successfully logged in.');
        }

        // If login fails for some other reason
        return redirect()->back()->withInput()->withErrors(['email' => 'Login failed. Please try again.']);
    }

    /**
     * Log the user out of the application.
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->to(route('admin.login'));
    }
}
