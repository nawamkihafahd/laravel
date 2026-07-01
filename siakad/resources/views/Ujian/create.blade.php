@extends('layouts.app')

@section('title', 'Home Page')

@section('content')

    <h1>Create Post</h1>
    <form action="{{ route('ujian.store') }}" method="POST">
        @csrf
        <input type="text" name="nama_ujian" placeholder="Nama" required><br>
        <label for="id_matpel">Mata Pelajaran:</label>
        <select name="id_matpel" id="id_matpel" required>
            @foreach($matpels as $matpel)
            <option value="{{$matpel->id_matpel}}">{{$matpel->nama_matpel}}</option>
            @endforeach
        </select><br>
        <label for="tanggal">Tanggal:</label><br>
        <input type="datetime-local" id="tanggal" name="tanggal" required></input><br>
        <input type="text" name="nilai_lulus" placeholder="Nilai Kelulusan" required><br>
        <button type="submit">Save</button>
    </form> 
@endsection