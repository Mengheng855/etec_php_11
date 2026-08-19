<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function admin(){
        if(auth()->user()->role!='admin'){
            return redirect('/login');
        }
        return view('admin.dashboard');
    }
    public function index()
    {
        return view('user.index');
    }
    public function register()
    {
        return view('auth.register');
    }
    public function login()
    {
        return view('auth.login');
    }
    public function create(Request $req)
    {
        try {
            $data = $req->validate([
                'name' => 'required',
                'email' => 'required|email',
                'password' => 'required|min:8'
            ]);
            $data['password'] = Hash::make($data['password']);
            User::create($data);
            return redirect('/login');
        } catch (Exception $e) {
            echo $e->getMessage();
        }
    }
    public function checkLogin(Request $req){
        $data = $req->validate([
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);
        if(Auth::attempt(['email'=>$data['email'],'password'=>$data['password']])){
            if(Auth::user()->role=='admin'){
                return redirect('/admin');
            }elseif(Auth::user()->role=='user'){
                return redirect('/');
            }else{
                return redirect('/login');
            }
        }
    }
    public function logout(){
        Auth::logout();
        return redirect('/');
    }
}
