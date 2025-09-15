<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Illuminate\Validation\Rules;

class AdminProfileController extends Controller
{
    /**
     * Display the admin's profile form.
     */
    public function edit(Request $request): View
    {
        return view('admin.profile.edit', [
            'admin' => Auth::guard('admin')->user(),
        ]);
    }

    /**
     * Update the admin's profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        $admin = Auth::guard('admin')->user();

        // Validate the request
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:admin,email,' . $admin->id],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        // Update basic fields
        $admin->fill($validated);

        // Handle password update
        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete the old avatar if it exists
            if ($admin->avatar && File::exists(storage_path('app/public/' . $admin->avatar))) {
                File::delete(storage_path('app/public/' . $admin->avatar));
            }

            // Store the new avatar and update the admin's avatar path
            $avatarPath = $request->file('avatar')->store('avatars/admin', 'public');
            $admin->avatar = $avatarPath;
        }

        // If the email is updated, set email_verified_at to null (if you have email verification for admins)
        if ($admin->isDirty('email')) {
            $admin->email_verified_at = null;
        }

        $admin->save();

        return Redirect::route('admin.profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the admin's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('adminDeletion', [
            'password' => ['required', 'current_password:admin'],
        ]);

        $admin = Auth::guard('admin')->user();

        // Delete the admin's avatar if it exists
        if ($admin->avatar && File::exists(storage_path('app/public/' . $admin->avatar))) {
            File::delete(storage_path('app/public/' . $admin->avatar));
        }

        // Logout the admin and delete the account
        Auth::guard('admin')->logout();

        $admin->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/admin/login');
    }

    /**
     * Update only the admin's basic information (without avatar).
     */
    public function updateInfo(Request $request): RedirectResponse
    {
        $admin = Auth::guard('admin')->user();

        // Validate the request
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:admin,email,' . $admin->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $admin->fill($validated);

        // Handle password update
        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }

        if ($admin->isDirty('email')) {
            $admin->email_verified_at = null;
        }

        $admin->save();

        return Redirect::route('admin.profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Update only the admin's avatar.
     */
    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $admin = Auth::guard('admin')->user();

        if ($request->hasFile('avatar')) {
            if ($admin->avatar && File::exists(storage_path('app/public/' . $admin->avatar))) {
                File::delete(storage_path('app/public/' . $admin->avatar));
            }

            $avatarPath = $request->file('avatar')->store('avatars/admin', 'public');
            $admin->avatar = $avatarPath;
            $admin->save();
        }

        return Redirect::route('admin.profile.edit')->with('status', 'profile-updated');
    }
}