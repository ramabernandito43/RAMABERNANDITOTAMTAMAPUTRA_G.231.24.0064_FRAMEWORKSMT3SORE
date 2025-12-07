<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Daftar Ulang Mahasiswa</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
<div class="container mt-2">

    <nav class="navbar navbar-expand navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">.: SIMA :.</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home.index') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('progdi.index') }}">Data Progdi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('pribadi.index') }}">Data Pribadi</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ route('mahasiswa.index') }}">Data Mahasiswa</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <h2 class="mt-3">Daftar Ulang Mahasiswa Baru</h2>

    @if(session('status'))
        <div class="alert alert-success mb-1 mt-1">{{ session('status') }}</div>
    @endif

    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf

        <!-- Select Program Studi -->
        <div class="form-group">
            <strong>Program Studi:</strong>
            <select name="id_progdi" class="form-control" required>
                <option value="">-- Pilih Program Studi --</option>
                @foreach($progdi as $pro)
                    <option value="{{ $pro->id_progdi }}">{{ $pro->nm_progdi }}</option>
                @endforeach
            </select>
        </div>

        <!-- NIM -->
        <div class="form-group">
            <strong>NIM:</strong>
            <input type="text" name="nim" class="form-control" placeholder="Nomor Induk Mahasiswa" required>
        </div>

        <!-- Data Pribadi -->
        <input type="hidden" name="id_pribadi" value="{{ $pribadi->id_pribadi }}">

        <div class="form-group">
            <strong>NIK:</strong>
            <input type="text" class="form-control" value="{{ $pribadi->nik }}" disabled>
        </div>

        <div class="form-group">
            <strong>Nama Mahasiswa:</strong>
            <input type="text" class="form-control" value="{{ $pribadi->nama_mahasiswa }}" disabled>
        </div>

        <div class="form-row">
            <div class="col">
                <div class="form-group">
                    <strong>Tempat Lahir:</strong>
                    <input type="text" class="form-control" value="{{ $pribadi->tempat_lahir }}" disabled>
                </div>
            </div>
            <div class="col">
                <div class="form-group">
                    <strong>Tanggal Lahir:</strong>
                    <input type="date" class="form-control" value="{{ $pribadi->tanggal_lahir }}" disabled>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Daftar</button>
    </form>

</div>
</body>
</html>
