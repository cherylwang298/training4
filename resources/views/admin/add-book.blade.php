@extends('admin.layout')

@section('title', 'Add Book')

@section('content')

<div class="max-w-2xl mx-auto">

    <div class="bg-white rounded-2xl shadow-lg p-8">

        <h1 class="text-3xl font-bold text-slate-800 mb-2">
            Add New Book
        </h1>

        <p class="text-gray-500 mb-8">
            Fill in the book information below.
        </p>

        <form action="{{route('admin.add.book')}}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Book Title
                </label>

                <input 
                    type="text" 
                    name="title" 
                    placeholder="Enter book title"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:border-transparent transition"
                >
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Book Description
                </label>

                <textarea 
                    name="description"
                    rows="5"
                    placeholder="Enter book description"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:border-transparent transition resize-none"
                ></textarea>
            </div>

            <div class="pt-4">
                <button 
                    type="submit"
                    class="bg-slate-800 hover:bg-slate-700 text-white font-semibold px-6 py-3 rounded-xl transition duration-300 shadow-md"
                >
                    Add Book
                </button>
            </div>

        </form>

    </div>

</div>

@endsection