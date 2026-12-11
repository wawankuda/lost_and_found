<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        return view('profil', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'identity' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'identity')->ignore($user->id),
            ],
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $user->update($validated);

        return redirect()->route('profil')->with('success', 'Perubahan profil berhasil disimpan.');
    }
}
