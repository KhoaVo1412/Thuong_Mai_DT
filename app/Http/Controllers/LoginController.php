<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    // public function user_login(Request $request)
    // {
    //     $credentials = $request->only('email', 'password');
    //     //dd($credentials);
    //     if (Auth::attempt($credentials)) {
    //         // Đăng nhập thành công
    //         $user = Auth::user();
    //         // dd($user);
    //         Session::put('message', 'Đăng nhập thành công');
    //         return redirect()->route('trang-chu', [
    //             'user' => $user,
    //         ]);
    //     } else {
    //         // Đăng nhập thất bại
    //         Session::put('message', 'Đăng nhập thất bại, kiểm tra lại thông tin!!!');
    //         return redirect('/login');
    //     }
    // }
    // public function user_logout()
    // {
    //     Auth::logout();
    //     Session::put('message', 'Đăng xuất thành công');
    //     return redirect('/login');
    // }
    public function home_admin()
    {
        $user = User::all()->count();
        return view('admin/dashboard', [
            'users' => $user,
        ]);
    }
    public function index()
    {
        $user = User::all()->count();

        return view('admin.login.login', [
            'title' => 'Login systems',
            'users' => $user,

        ]);
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->input('remember', false);

        if (Auth::attempt($credentials, $remember)) {
            Session::put('message', 'Login Success');
            return view('admin/dashboard');
        }

        Session::flash('error', 'Tài khoản hoặc mật khẩu không chính xác!');
        return redirect()->back();
    }
}
