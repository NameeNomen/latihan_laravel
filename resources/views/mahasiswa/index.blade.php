<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tambah mahasiswa</h1>
    <form action="/mahasiswa" method="post">
        @csrf
        <input type="text" name="nama" id="" placeholder="nama"><br>
        <input type="text" name="nim" id="" placeholder="nim"><br>
        <button type="submit">simpan</button>
    </form>
    <h2>list mahasiswa</h2>
    <ul>
        @foreach($data as $mhs)
        <li>{{$mhs->nama}}-{{$mhs->nim}}</li>
        @endforeach
    </ul>
</body>
</html>