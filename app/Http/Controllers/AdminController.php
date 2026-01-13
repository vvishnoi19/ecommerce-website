<?php

namespace App\Http\Controllers;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller {
    public function login( Request $request ) {
        $validation = $request->validate( [
            'name'=>'required',
            'password'=>'required',
        ] );
        $admin = Admin::where( [
            [ 'name', '=', $request->name ],
        ] )->first();
        
        if(!$admin){
            return back()->withErrors(['user' => 'User does not exist'])->withInput();
        }

        if($admin->password !== $request->password){
            return back()->withErrors(['user' => 'Incorrect password'])->withInput();
        }

        Session::put('admin',$admin);
        return redirect('dashboard');
    }

    public function dashboard(){
        $admin=Session::get('admin');
        return view('admin',['admin' => $admin]);
    }
    

}
