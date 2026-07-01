@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
    <h1>All Posts</h1>
    <a href="{{ route('ujian.create') }}">Buat Siswa Baru</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <table>
        <tr>
            <td>Nama</td>
            <td>Mata Pelajaran</td>
            <td>Tanggal</td>
            <td>Nilai Lulus</td>
            <td>Aksi</td>
        </tr>
        @foreach($ujians as $ujian)
            <tr>
                <td>{{ $ujian->nama_ujian }}</td>
                <td>{{ $ujian->mataPelajaran->nama_matpel }}</td>
                <td>{{ $ujian->tanggal}}</td>
                <td>{{ $ujian->nilai_lulus }}</td>
                <td>
                    <a href="{{ route('ujian.show', $ujian->id_ujian) }}">View</a>
                    <a href="{{ route('ujian.edit', $ujian->id_ujian) }}">Edit</a>
                    <form action="{{ route('ujian.destroy', $ujian->id_ujian) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection

