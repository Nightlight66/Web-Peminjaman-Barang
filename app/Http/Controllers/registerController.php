<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class registerController extends Controller
{
    public function create(){
        
        return view('register.register',[
            'title'=>'register'
        ]);
    }

    public function show()
    {
        return view('register.register',['role'=>Role::all()]);
    }

    public function store(Request $request){
        
        //return $request->all();
        $validatedData = $request->validate([ //validate data
            'name'=>'required|min:3|max:255',
            'email'=>'required|email|unique:users',
            'password'=>'required|min:6',
            'role_id'=>'required'
        ]);
        
        $validatedData['password']= Hash::make($validatedData['password']); //hashing data
        User::create($validatedData); //mengirimkan ke database
        // $request->session()->flash('success','berhasil membuat akun, silahkan login'); //flash message
        return redirect('/login')->with('success','berhasil membuat akun, silahkan login');
        //dd('berhasil');


}
}
