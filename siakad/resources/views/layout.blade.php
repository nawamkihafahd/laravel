<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'My Application' }}</title>
</head>
<body>
    <nav>
        <ul>
            <li><a href="{{ route('siswa.index')}}">Siswa</a></li>
            <li><a href="{{ route('matapelajaran.index')}}">Mata Pelajaran</a></li>
            <li><a href="{{ route('ujian.index')}}">Ujian</a></li>
            <li><a href="{{ route('peserta.index')}}">Peserta</a></li>
        </ul>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>