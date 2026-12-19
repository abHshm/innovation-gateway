<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users', ['users' => User::orderBy('name')->paginate(20)]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate(['role' => 'required|in:'.implode(',', User::ROLES)]);

        if ($user->id === $request->user()->id && $data['role'] !== 'admin') {
            return back()->withErrors(['role' => __('You cannot remove your own admin role.')]);
        }
        $user->update($data);

        return back()->with('success', __('Role updated.'));
    }
}
