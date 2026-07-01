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
    <form action="{{ route('siswa.update', $siswa->nis) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="nama" placeholder="Nama" value="{{ $siswa->nama }}" required><br>
        <input type="text" name="nis" placeholder="NIS" value="{{ $siswa->nis }}" required><br>
        <textarea name="alamat" placeholder="Alamat" required>{{ $siswa->alamat}}</textarea><br>
        <button type="submit">Save</button>
    </form> 
@endsection