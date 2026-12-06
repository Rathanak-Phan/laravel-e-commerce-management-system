<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AccountController extends Controller
{
    // ---------------------------------------------------------------- UI

    /** Account overview. */
    public function showAccount(): View
    {
        return view('account.index');
    }

    /** Saved addresses. */
    public function showAddresses(): View
    {
        return view('account.addresses');
    }

    // ------------------------------------------------------------- Logic (placeholders)

    /** Save a new address. */
    public function addAddress(): RedirectResponse
    {
        return back();
    }

    /** Delete a saved address. */
    public function removeAddress(int $id): RedirectResponse
    {
        return back();
    }
}
