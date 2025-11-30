<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PasswordController extends Controller
{
    /**
     * Create a new password controller instance.
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function getEmail()
    {
        return view('pages.forgot_password');
    }

    public function postEmail(Request $request)
    {
        if (getcong('recaptcha') == 1) {
            $this->validate($request, [
                'email' => 'required|email',
                'term' => 'required',
                'g-recaptcha-response' => 'required|captcha'
            ]);
        } else {
            $this->validate($request, [
                'email' => 'required|email',
                'term' => 'required'
            ]);
        }

        $response = Password::sendResetLink(
            $request->only('email'),
            function ($message) {
                $message->subject('Your Password Reset Link');
                $message->sender(getcong('site_email'));
            }
        );

        switch ($response) {
            case Password::RESET_LINK_SENT:
                return redirect()->back()->with('flash_message', 'As per your request to change password, we have sent you the link to reset it.');

            case Password::INVALID_USER:
            default:
                return redirect()->back()->withErrors(['email' => trans($response)]);
        }
    }

    public function getReset($token = null)
    {
        if (is_null($token)) {
            throw new NotFoundHttpException;
        }

        return view('pages.reset_password')->with('token', $token);
    }

    public function postReset(Request $request)
    {
        if (getcong('recaptcha') == 1) {
            $this->validate($request, [
                'token' => 'required',
                'email' => 'required|email',
                'term' => 'required',
                'password' => 'required|confirmed|min:8',
                'g-recaptcha-response' => 'required|captcha'
            ], [
                'password.regex' => 'Password must be at least 8 characters in length.'
            ]);
        } else {
            $this->validate($request, [
                'token' => 'required',
                'email' => 'required|email',
                'term' => 'required',
                'password' => 'required|confirmed|min:8'
            ], [
                'password.regex' => 'Password must be at least 8 characters in length.'
            ]);
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
                Auth::logout();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect('/login')->with('success.message', trans($status));
        } else {
            return redirect()->back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => trans($status)]);
        }
    }
}
