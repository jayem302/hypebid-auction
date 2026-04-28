<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended($this->getRedirectRoute($request->user()) . '?verified=1');
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        return redirect()->intended($this->getRedirectRoute($request->user()) . '?verified=1');
    }

    /**
     * Determine the redirect route based on user role.
     */
    private function getRedirectRoute($user)
    {
        if ($user->role === 'admin') {
            return route('admin.dashboard'); 
        } elseif ($user->role === 'seller') {
            return route('dashboard'); // Update to match your actual route
        } elseif ($user->role === 'bidder') {
            return route('auctions.index');
        }
        
        return '/';
    }
}