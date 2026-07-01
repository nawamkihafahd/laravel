@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
    <h1>All Posts</h1>
    <a href="{{ route('matapelajaran.create') }}">Buat Siswa Baru</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <table>
        <tr>
            <td>Nama</td>
            <td>Aksi</td>
        </tr>
        @foreach($mataPelajarans as $mataPelajaran)
            <tr>
                <td>{{ $mataPelajaran->nama_matpel }}</td>
                <td>{{ $mataPelajaran->id_matpel }}</td>
                <td>
                    <a href="{{ route('matapelajaran.show', $mataPelajaran->id_matpel) }}">View</a>
                    <a href="{{ route('matapelajaran.edit', $mataPelajaran->id_matpel) }}">Edit</a>
                    <form action="{{ route('matapelajaran.destroy', $mataPelajaran->id_matpel) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection

