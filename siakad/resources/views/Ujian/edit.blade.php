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
    <form action="{{ route('ujian.update', $ujian->id_ujian) }}" method="POST">
        @csrf
        @method('PUT')
        <input type="text" name="nama_ujian" placeholder="Nama" value="{{$ujian->nama_ujian}}" required><br>
        <label for="id_matpel">Mata Pelajaran:</label>
        <select name="id_matpel" id="id_matpel" required>
            @foreach($matpels as $matpel)
            <option value="{{$matpel->id_matpel}}" @if($ujian->id_matpel == $matpel->id_matpel) selected @endif>{{$matpel->nama_matpel}}</option>
            @endforeach
        </select><br>
        <label for="tanggal">Tanggal:</label><br>
        <input type="datetime-local" id="tanggal" name="tanggal" value="{{$ujian->tanggal}}" required></input><br>
        <input type="text" name="nilai_lulus" placeholder="Nilai Kelulusan" value="{{$ujian->nilai_lulus}}" required><br>
        <button type="submit">Save</button>
    </form>
    
    Peserta:
    <table>
        <tr>
            <th>Nama Peserta</th>
            <th>NIS</th>
            <th>Nilai</th>
            <th>Lulus</th>
            <th>Aksi</th>
        </tr>
        @foreach($ujian->pesertas as $peserta)
            <tr>
                <td>{{$peserta->siswa->nama}}</td>
                <td>{{$peserta->peserta}}</td>
                <td>
                    <form action="{{ route('ujian.updatepeserta') }}" method="POST">
                        @csrf
                            <input type="text" name="nilai" placeholder="Nilai" value="{{$peserta->nilai}}">
                            <input type="hidden" name="peserta" value="{{$peserta->peserta}}"></input>
                            <input type="hidden" name="id_ujian" value="{{$ujian->id_ujian}}"></input>

                        <button type="submit">Save</button>
                    </form>
                </td>
                <td>
                    
                    @if(!$peserta->nilai)
                    @elseif($peserta->nilai >= $ujian->nilai_lulus)
                        Lulus
                    @else
                        Tidak Lulus
                    @endif
                </td>
                <td>
                    <form action="{{ route('ujian.destroypeserta')}}" method="POST" style="display:inline;">
                        @csrf
                            <input type="hidden" name="peserta" value="{{$peserta->peserta}}"></input>
                            <input type="hidden" name="id_ujian" value="{{$ujian->id_ujian}}"></input>
                            <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
        Tambah Peserta:
        <br>
        <form action="{{ route('ujian.storepeserta') }}" method="POST">
            @csrf
                <label for="peserta">Siswa:</label>
                   <select name="peserta" id="peserta" required>
                        @foreach($siswas as $siswa)
                        <option value="{{$siswa->nis}}">{{$siswa->nis}} - {{$siswa->nama}}</option>
                        @endforeach
                   </select><br>
                <input type="text" name="nilai" placeholder="Nilai"></input><br>
                <input type="hidden" name="id_ujian" value="{{$ujian->id_ujian}}"></input><br>
               

                <button type="submit">Save</button>
            </tr>
        </form> 
    
@endsection