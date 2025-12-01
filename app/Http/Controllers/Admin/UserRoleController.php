<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserRoleController extends Controller
{
    public function index()
    {
        $users = User::where('role', '!=', 'admin')->orderBy('name')->get();

        return view('admin.users.index', compact('users'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,professor,student'
        ]);

        $user->update([
            'role' => $request->role
        ]);

        return redirect()->route('admin.users')->with('message', 'Role updated successfully.');
    }
}
