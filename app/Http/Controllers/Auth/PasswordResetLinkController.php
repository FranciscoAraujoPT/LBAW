<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordResetLinkController extends Controller
{
    public function create(){
        return view('auth.forgot_password');
    }

    public function store(Request $request){
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', 'A password reset link was sent to the email.');
        }

        return back()->withErrors([
            'email' => 'There\'s no account with that email.'
        ]);
    }
}
