<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Auth\ForgotPasswordRequest;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    /**
     * Display the form to request a password reset link.
     *
     * @return View
     */
    public function showLinkRequestForm(): View
    {
        return view('admin.auth.passwords.email');
    }

    /**
     * Send a reset link to the given user.
     *
     * @param ForgotPasswordRequest $request
     * @return RedirectResponse
     */
    public function sendResetLinkEmail(ForgotPasswordRequest $request): RedirectResponse
    {
        // Check if admin exists
        $admin = Admin::where('email', $request->email)->first();

        if ( ! $admin) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['email' => 'We can\'t find an admin with that email address.']);
        }

        // Send password reset email
        $status = Password::broker('admins')->sendResetLink(
            $request->only('email')
        );

        if (Password::RESET_LINK_SENT === $status) {
            return redirect()->back()
                ->with('status', 'We have emailed your password reset link!');
        }

        return redirect()->back()
            ->withInput()
            ->withErrors(['email' => __($status)]);
    }
}
