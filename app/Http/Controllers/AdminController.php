<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class AdminController extends Controller
{
    public function books()
    {
        $response = Http::withToken(session('token'))
        ->get(env('API_BASE_URL') . '/books');
        
        // custom token
        // Http::withToken(session('token'))
            // ->get(env('API_BASE_URL') . '/admin/books');

        // jwt 
        // Http::withToken(session('token'))
        //->get(env('API_BASE_URL') . '/books');

        if (!$response->successful()) {
            return view('admin.books', [
                'books' => []
            ]);
        }

        return view('admin.books', [
            'books' => $response->json()
        ]);
    }

    public function openDashboard(){
        return redirect()->route('admin.dashboard');
    }

    public function addBook(){
        
    }
    
    }