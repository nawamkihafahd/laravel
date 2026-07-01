@extends('layouts.app')

@section('title', 'Home Page')

@section('content')

    <h1>Create Post</h1>
    <form action="{{ route('matapelajaran.store') }}" method="POST">
        @csrf
        <input type="text" name="nama_matpel" placeholder="Nama" required><br>
        <button type="submit">Save</button>
    </form> 
@endsection