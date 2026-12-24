<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class CustomerProfileController extends Controller
{
    /**
     * Halaman profil customer (dengan alamat).
     */
    public function index()
    {
        $user = Auth::user();
        return view('customers.profile.index', compact('user'));
    }

    /**
     * Update informasi profil (nama, email, phone, alamat).
     */
    public function update(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone'   => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()->route('customer.profile.index')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Ubah password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = User::findOrFail(Auth::id());
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('customer.profile.index')
            ->with('success', 'Password berhasil diubah!');
    }
}
