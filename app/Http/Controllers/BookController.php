<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class BookController extends Controller
{
    //

    public function index(){
      
        $response = Http::withToken(session('token'))
        ->get(env('API_BASE_URL') . '/books');

        if (!$response->successful()) {
            return view('user.books', [
                'books' => []
            ]);
        }

        $books = $response->json();

        return view('user.books', [
            'books' => $books
        ]);


    }

    public function addBook(Request $request){

        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        $response = Http::withToken(session('token'))
        ->post(env('API_BASE_URL') . '/admin/add-book', [
            'title' => $request->title,
            'description' => $request->description,
        ]);

        if (!$response->successful()) {
            // return back()->with('error', 'Failed to add book');
            dd([
            'status' => $response->status(),
            'body' => $response->body(),
            'json' => $response->json(),
        ]);
        }

        return redirect()->route('admin.books')->with('success', 'Book added successfully');

    }



}
