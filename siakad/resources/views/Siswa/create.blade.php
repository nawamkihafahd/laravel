@extends('layouts.app')

@section('title', 'Home Page')

@section('content')

    <h1>Create Post</h1>
    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf
        <input type="text" name="nama" placeholder="Nama" required><br>
        <input type="text" name="nis" placeholder="NIS" required><br>
        <textarea name="alamat" placeholder="alamat" required></textarea><br>
        <button type="submit">Save</button>
    </form> 
@endsection