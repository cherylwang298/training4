@extends('admin.layout')

@section('content')

<h1 class="text-3xl font-bold mb-8 text-slate-800">
    Admin Dashboard
</h1>

<p class="text-gray-600 mb-10">
    Welcome admin!
</p>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <a href="{{route('admin.books')}}"
       class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">

        <h2 class="text-xl font-bold text-slate-800 mb-2">
            View All Book
        </h2>

        <p class="text-gray-500 text-sm">
            Lihat semua data buku
        </p>

    </a>


    <a href=""
       class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">

        <h2 class="text-xl font-bold text-slate-800 mb-2">
            Add Book
        </h2>

        <p class="text-gray-500 text-sm">
            Tambahkan buku baru ke library
        </p>

    </a>


    <a href="/admin/books"
       class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">

        <h2 class="text-xl font-bold text-slate-800 mb-2">
            Edit Book
        </h2>

        <p class="text-gray-500 text-sm">
            Ubah data buku yang sudah ada
        </p>

    </a>


    <a href="/admin/books"
       class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">

        <h2 class="text-xl font-bold text-slate-800 mb-2">
            Update Books
        </h2>

        <p class="text-gray-500 text-sm">
            Update & kelola semua buku
        </p>

    </a>

</div>

@endsection