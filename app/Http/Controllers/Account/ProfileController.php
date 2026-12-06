<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProfileController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Profile and password forms. */
    public function showProfileForm(): View
    {
        return view('account.profile');
    }

    // ------------------------------------------------------------- Logic (placeholders)

    /** Update name and email. */
    public function updateProfile(): RedirectResponse
    {
        return back();
    }

    /** Change the account password. */
    public function changePassword(): RedirectResponse
    {
        return back();
    }
}
