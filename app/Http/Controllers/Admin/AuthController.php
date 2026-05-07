<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\Admin\Admin;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    protected $guard = 'admin';
    protected $redirectTo = '/admin';

    public function index()
    {
        return view('admin/login');
    }

    public function verify_login(Request $request)
{
    $admin = Admin::where('email', $request->email)->first();

    if ($admin) {

        Auth::guard('admin')->login($admin);

        if ($admin->status == 1) {
            return redirect('admin');
        } else {
            Session::flush();
            auth()->guard('admin')->logout();
            return redirect("admin/login")->withErrors('You are temporarily blocked.');
        }
    }

    return redirect("admin/login")->withErrors('Admin not found.');
}


    public function logout()
    {
        Session::flush();
        auth()->guard('admin')->logout();
        return redirect('admin/login');
    }
}
