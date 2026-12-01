<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AccountStatusController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('account.status', [
            'accountStatus' => $request->user()->account_status,
            'rejectionReason' => $request->user()->rejection_reason,
        ]);
    }
}
