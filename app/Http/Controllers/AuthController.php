<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $response = Http::post(env('API_BASE_URL') . '/login', [
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if (!$response->successful()) {
            return back()->with('error', 'Login failed');
        }

        session([
            'token' => $response['token'],
            'user' => $response['user'],
        ]);

        $role = session('user')['role'];

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        

        return redirect('/home');
    }

    public function logout()
    {
        $role = session('user')['role'];

        Http::withToken(session('token'))
            ->post(env('API_BASE_URL') . '/logout');

        session()->flush();


        if($role === 'admin'){
            return redirect('/admin');
        }
        return redirect('/login');
    }
}