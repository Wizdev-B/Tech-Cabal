<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function show_register() {
        return view('register');
    }

    public function show_login() {
        return view('login');
    }

    public function handle_register(Request $req) {

         $data = $req->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6'
    ]);

    $data['password'] = Hash::make($data['password']);

    User::create($data);

    return redirect('/login')->with('success', 'Registration successful. Please log in.');
    }

public function handle_login(Request $req) {
         $email = $req-> email;
        $password = $req-> password;
            $req->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
    ]);

    $response = Auth::attempt(['email' => $email, 'password' => $password]);
    if ($response === true) {
        return redirect('/admin');
    } else {
        return redirect('/');
    }
    }

    public function admin() {
        $login = Auth::check();
        $all_posts = Post::all();
        $latest_post = Post::latest()->with('category')->take(3)->get();
        if ($login) {
            return view('admin', compact('latest_post', 'all_posts'));
        } else {
            return redirect('/login');
        }
        
    }

    function Logout() {
    Auth::logout();
    return redirect('/login');
}
}
