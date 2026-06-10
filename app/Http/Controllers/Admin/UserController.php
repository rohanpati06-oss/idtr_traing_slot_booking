<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Institute;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('institute')
            ->where('role', 'institute')
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $institutes = Institute::where('status',1)->get();

        return view('admin.users.create', compact('institutes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'institute_id' => 'required',
            'name'         => 'required',
            'email'        => 'required|email|unique:users,email',
            'mobile'       => 'required',
            'password'     => 'required|min:6',
        ]);
        User::create([
            'institute_id' => $request->institute_id,
            'name'         => $request->name,
            'email'        => $request->email,
            'mobile'       => $request->mobile,
            'password'     => Hash::make($request->password),
            'role'         => 'institute',
            'status'       => 1,
        ]);

        return redirect()
            ->route('users.index')
            ->with('success','Institute User Created Successfully');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        $institutes = Institute::where('status',1)->get();

        return view('admin.users.edit', compact(
            'user',
            'institutes'
        ));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([

            'institute_id' => 'required',
            'name'         => 'required',
            'email'        => 'required|email|unique:users,email,'.$user->id,
            'mobile'       => 'required',
            //'password'     => 'nullable|min:6',
        ]);

        $data = [
            'institute_id' => $request->institute_id,
            'name'         => $request->name,
            'email'        => $request->email,
            'mobile'       => $request->mobile,
            'status'       => $request->status,
        ];

        if(!empty($request->password)){
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success','User Updated Successfully');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return redirect()
            ->route('users.index')
            ->with('success','User Deleted Successfully');
    }
}