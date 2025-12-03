<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use  Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //
    public function index(){
     $users =  User::where('role', 'user')->paginate(10);
      return view('admin.users.list',[
        'users' => $users

      ]);
    }
    public function edit($id){
       $user = User::findOrFail($id);
      // dd($user);
        return view('admin.users.edit',[
            'user' => $user
        ]);

    }
    public function update(Request $request, $id)
{
    $validator = Validator::make($request->all(), [
        'name'  => 'required|min:3',
        'email' => 'required|email|unique:users,email,' . $id,
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $user = User::findOrFail($id); // ✅ route se jo id aayi hai usko use karo
    $user->name        = $request->name;
    $user->email       = $request->email;
    $user->mobile      = $request->mobile;
    $user->desgination = $request->desgination; 
    $user->save();

    return redirect()->route('admin.users')
        ->with('success', 'User Updated Successfully');
}
public function destory($id) {
    $user = User::find($id);

    if ($user == null) {
        session()->flash('error', 'User Not Found');
        return response()->json(['status' => false]);
    } else {
        $user->delete();
        session()->flash('success', 'User Deleted Successfully');
        return redirect()->route('admin.users');
    }
}



public function employers()
{
    $employers = User::where('role', 'employer')->paginate(10); // sirf employer role
    return view('employer.list', compact('employers'));
}


   
}
