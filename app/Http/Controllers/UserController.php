<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Models\User;
use Illuminate\Support\Facades\File;

class UserController extends Controller
{
    // admin
    function admin_page()
    {
        if (Auth::user()->role == 'admin')
            return view('admin');
        else
            return redirect('/dashboard');
    }
    function admin_user_manager()
    {
        $users = User::where('role', "!=", "admin")->paginate(1);

        return view('admin_user_manager/admin-user-manager', compact('users'));
    }

    function admin_user_find(Request $request)
    {
        $user = $request->user;
        $users = User::where('role', '!=', 'admin')
            ->where(function ($q) use ($user) {
                $q->where('email', 'LIKE', "%$user%")
                    ->orWhere('name', 'LIKE', "%$user%");
            })
            ->paginate(1);
        $routeName = \Route::currentRouteName();

        return view('admin_user_manager/admin-user-manager', compact('users', 'routeName'));
    }

    function admin_user_delete($id)
    {
        User::find($id)->delete();

        return redirect('/admin/user-manager');
    }
}
