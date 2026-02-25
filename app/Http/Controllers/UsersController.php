<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profile;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Response;
use DB;

class UsersController extends Controller
{
    public function google_login() {
        return Socialite::driver('google')->redirect();
    }
    public function google_callback() {
        try {
            $google = Socialite::driver('google')->user();
            // dd($google->user['name']);
            $user = User::where('google_id', $google->id)->first();
            if($user) {
                Auth::login($user);
                return redirect()->intended('/');
            } else {
                $user_by_email = User::where('email', $google->email)->first();
                if($user_by_email) {
                    Auth::login($user_by_email);
                    return redirect()->intended('/');
                }
                return view('user.create_username', [
                    'user' => $google,
                ]);
            }
        } catch (\Throwable $th) {
            return redirect('/?info=Autentikasi gagal');
        }
    }
    public function google_register(Request $request) {
        // $get_name = str_replace(' ', '', $google->name);
        $username = strtolower($request->google_username);
        // dd($username);
        $create = User::create([
            'username' => $username,
            'email' => $request->google_email,
            'google_id' => $request->google_id,
            'password' => bcrypt($request->google_email),
            'email_verified_at' => date('Y-m-d H:i:s', time()),
        ]);
        Auth::login($create);
        return redirect()->intended('/');
    }
    public function register()
    {
        return view('auth.register',[
            //
        ]);
    }
    public function store(Request $request){
        if($request['password'] != $request['password_confirmation']){
            return back()->with('error',"Konfirmasi password tidak sesuai!");
        } if($request['email'] == null){
            return back()->with('error',"Email tidak boleh kosong!");
        }
        $email = $request['email'];
        $email_exist = User::where('email', $email)->first();
        if($email_exist) {
            return back()->with('error', 'Email ini telah terdaftar');
        }
        $validateData = $request->validate([
            "username" => 'required|unique:users|max:24',
            "email" => 'required|email:rfc,dns|unique:users|max:100',
            "password" => 'required|min:6|max:24',
        ]);
        $password = Hash::make($request['password']);

        $username = strtolower(preg_replace('/[^A-Za-z0-9\_]/', '', $request->username));
        $create_user = User::create([
            'username' => $username,
            "email" => $email,
            "password" => $password,
        ]);
        if($create_user) {
            return redirect('/')->with('success', 'Registrasi berhasil!');
        } else {
            return back()->with('error', 'Registrasi gagal!');
        }
        
    }
    public function login()
    {
        return view('auth.login',[ 'page_title' => 'Login Page' ]);
    }
    public function authenticate(Request $request)
    {
        $email = $request['email'];
        $credentials = $request->validate([
            // 'email' => 'required|email:dns',
            'email' => 'required|email',
            'password' => ['required']
        ]);
        if($request['remember'] == 'true'){ $remember = true; } else { $remember = false; }
        
        if(Auth::attempt([
            'email' => $email, 'password' => $request['password']
        ], $remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/home');
        }
        return back()->with('error', 'Email atau password kamu tidak sesuai!');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
    public function update_password(Request $request){
        $user_id = Auth::user()->id;
        $password = $request['password'];
        $password_confirmation = $request['password_confirmation'];
        if($password != $password_confirmation){ back()->with("error", "Password confirmation doesn't match!"); }

        $validateData = $request->validate([ "password" => 'required|min:6' ]);
        $password = Hash::make($request['password']);
        $password_update = User::where('id',$user_id)->update(["password" => $password]);
        return redirect('/profile')->with('success', 'Password updated!');
    }
    public function ajax_user(Request $request)
    {
        switch ($request->action) {
            case 'google_username':
                $username = $request->username;
                $username_exist = User::where('username', $username)->first();
                if($username_exist) {
                    return Response::json(['accept' => false, 'message' => 'username tersebut sudah digunakan oleh orang lain']); 
                } else {
                    if(!preg_match("#^[a-zA-Z0-9_]+$#", $username)) {
                        return Response::json(['accept' => false, 'message' => 'hanya dapat menggunakan kombinasi huruf, angka, dan garis bawah']); 
                    }
                    return Response::json(['accept' => true, 'message' => 'username dapat digunakan']); 
                }
            break;
        }
    }
}
