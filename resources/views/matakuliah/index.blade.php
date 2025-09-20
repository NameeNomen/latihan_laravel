<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tambah mahasiswa</h1>
    <form action="/matakuliah" method="post">
        @csrf
        <input type="text" name="mata_pelajaran" id="" placeholder="mata pelajaran"><br>
        <input type="text" name="semster" id="" placeholder="semster"><br>
        <input type="text" name="nama_dosen" id="" placeholder="nama_dosen"><br>
        <input type="text" name="sks" id="" placeholder="sks"><br>
        <button type="submit">simpan</button>
    </form>
    <h2>list mahasiswa</h2>
    <ul>
        @foreach($matkul as $mhs)
        <li>{{$mhs->mata_pelajaran}</li>
        <li>{{$mhs->nama_dosen}}</li>
        <li>{{$mhs->semeter}</li>
        <li>{{$mhs->sks}}</li>
        @endforeach
    </ul>
</body>
</html>