<?php

namespace App\Http\Controllers;

use App\Helpers\ImageHelper;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('v_profile.edit', [
            'profile' => Auth::user(),
        ]);
    }

    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $rules = [
            'nama' => 'required|max:255',
            'email' => 'required|email|max:255|unique:user,email,' . $user->id,
            'hp' => 'required|min:10|max:13',
            'password' => 'nullable|string|min:8|confirmed',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png,gif|file|max:1024',
        ];

        $messages = [
            'foto.image' => 'Format gambar harus jpeg, jpg, png, atau gif.',
            'foto.max' => 'Ukuran file maksimal 1024 KB.',
        ];

        $validatedData = $request->validate($rules, $messages);

        if ($request->filled('password')) {
            $validatedData['password'] = bcrypt($request->password);
        } else {
            unset($validatedData['password']);
        }

        if ($request->hasFile('foto')) {
            if ($user->foto) {
                $oldImagePath = public_path('storage/img-user/' . $user->foto);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $file = $request->file('foto');
            $extension = $file->getClientOriginalExtension();
            $fileName = date('YmdHis') . '_' . uniqid() . '.' . $extension;
            $directory = 'storage/img-user/';
            ImageHelper::uploadAndResize($file, $directory, $fileName, 385, 400);
            $validatedData['foto'] = $fileName;
        }

        $user->update($validatedData);

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}
