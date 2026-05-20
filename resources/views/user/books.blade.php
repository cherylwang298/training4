@extends('user.layout')

@section('title', 'All Books')

@section('content')

<h1 class="text-3xl font-bold mb-8 text-slate-800">
    All Book
</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
   @forelse($books as $book)
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-xl font-bold">
            {{ $book['title'] }}
        </h2>

        <p class="text-gray-500">
            {{ $book['description'] }}
        </p>
    </div>
@empty
    <p>No book found</p>
@endforelse
</div>

@endsection