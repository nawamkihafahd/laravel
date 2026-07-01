@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
    <h1>All Posts</h1>
    <a href="{{ route('siswa.create') }}">Buat Siswa Baru</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <table>
        <tr>
            <td>NIS</td>
            <td>Nama</td>
            <td>Alamat</td>
            <td>Aksi</td>
        </tr>
        @foreach($siswas as $siswa)
            <tr>
                <td>{{ $siswa->nis }}</td>
                <td>{{ $siswa->nama }}</td>
                <td>{{ $siswa->alamat }}</td>
                <td>
                    <a href="{{ route('siswa.show', $siswa->nis) }}">View</a>
                    <a href="{{ route('siswa.edit', $siswa->nis) }}">Edit</a>
                    <form action="{{ route('siswa.destroy', $siswa->nis) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection

