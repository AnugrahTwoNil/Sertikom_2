<?php


namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function create(){
        return view('admin.create_data_admin');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'admin'
        ]);

        return redirect()->route('admin_users.index')->with('success', 'Admin berhasil ditambahkan.');
    }

    public function index(Request $request)
    {
        $users = User::where('role', 'admin')
                    ->when($request->search, function($query) use ($request) {
                        $query->where('name', 'like', '%' . $request->search . '%')
                            ->orWhere('email', 'like', '%' . $request->search . '%');
                    })
                    ->paginate(10);
        return view('admin.TableAdmin', compact('users'));
    }

    public function show($id): View
    {
        $user = User::findOrFail($id);
        return view('admin.show_edit_admin', compact('user'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user = User::findOrFail($id);
        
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

        return redirect()->route('admin_users.index')->with('status', 'profile-updated');
    }

    public function destroy(User $admin_user){
        $admin_user->delete();
        return redirect()->back();
    }
}
