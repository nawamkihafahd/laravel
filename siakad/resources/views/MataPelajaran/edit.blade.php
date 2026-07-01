@extends('layouts.app')

@section('title', 'Home Page')

@section('content')

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <h1>Create Post</h1>
    <form action="{{ route('matapelajaran.update', $matapelajaran->id_matpel) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="nama_matpel" placeholder="Nama" value="{{ $matapelajaran->nama_matpel }}" required><br>
        <button type="submit">Save</button>
    </form> 
@endsection