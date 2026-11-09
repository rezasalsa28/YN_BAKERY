<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'owner') {
            return view('admins.dashboard');
        }

        if ($user->role === 'cashier') {
            return view('cashiers.dashboard');
        }

        if ($user->role === 'customer') {
            return view('customers.dashboard');
        }

        abort(403, 'Unauthorized access.');
    }
}
