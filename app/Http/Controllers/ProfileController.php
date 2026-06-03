<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use App\Models\User;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }


    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . auth()->id(),
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user = User::findOrFail(auth()->id());
        
        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->password) {
            $user->password = bcrypt($request->password);
        }
        
        if ($request->filled('profile_photo_cropped')) {
            $base64    = $request->input('profile_photo_cropped');
            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64));
            $filename  = 'profile_photos/' . uniqid() . '.jpg';
            \Storage::disk('public')->put($filename, $imageData);

            if ($user->profile_photo) {
                \Storage::disk('public')->delete($user->profile_photo);
            }

            $user->profile_photo = $filename;

        } elseif ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) {
                \Storage::disk('public')->delete($user->profile_photo);
            }

            $user->profile_photo = $request->file('profile_photo')->store('profile_photos', 'public');
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function setup(): View
    {
        return view('profile.setup');
    }

public function store(Request $request): RedirectResponse
{
    $user = $request->user();

    if ($request->filled('profile_photo_cropped')) {
        // handle base64 cropped image
        $base64 = $request->input('profile_photo_cropped');
        $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64));
        $filename = 'profile_photos/' . uniqid() . '.jpg';
        \Storage::disk('public')->put($filename, $imageData);
        $user->profile_photo = $filename;
        $user->save();
    } elseif ($request->hasFile('profile_photo')) {
        // fallback: handle normal file upload
        $user->profile_photo = $request->file('profile_photo')->store('profile_photos', 'public');
        $user->save();
    }

    return redirect()->route('user_dashboard');
}
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
