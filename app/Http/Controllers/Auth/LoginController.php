<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class LoginController extends Controller
{

    /**
     * Show the login form.
     *
     * If the user is already authenticated, redirect them
     * to the cards dashboard instead of showing the form.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('campaigns.index');
        } else {
            return view('auth.login');
        }
    }

    /**
     * Process an authentication attempt.
     *
     * Validates the incoming request, checks the provided
     * credentials, and logs the user in if successful.
     * The session is regenerated to protect against session fixation.
     */
    public function authenticate(Request $request): RedirectResponse
    {
        // Validate the request data
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user && $user->status !== 'Active') {

            $message = match ($user->status) {
                'Deleted' => 'This account has been deleted and cannot be accessed.',
                'Suspended' => function () use ($user) {
                        // Get the latest block
                        $block = $user->blocks()->latest('start_date')->first();

                        if ($block) {
                            if ($block->is_permanent) {
                                return 'This account has been suspended permanently.';
                            } elseif ($block->end_date) {
                                return 'This account has been suspended until ' . $block->end_date->format('F j, Y H:i') . '.';
                            }
                        }

                        return 'This account has been suspended.';
                    },
                'Banned' => 'This account has been banned.',
            };

            // If message is a closure (for Suspended), call it
            if ($message instanceof \Closure) {
                $message = $message();
            }

            return back()->withErrors(['email' => $message]);
        }

        // Attempt to authenticate and log in the user
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('campaigns.index'));
        }

        return back()->withErrors([
            'password' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
}
