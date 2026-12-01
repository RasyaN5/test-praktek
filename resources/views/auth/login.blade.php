<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container w-100">
        <form action="{{ route('barang.store') }}" method="post" class="form-control mb-4 justify-content-center align-items-center d-grid">
            @csrf
            <input type="text" required name="name" placeholder="Masukan Nama" class="form-control mb-2">
            <input type="email" required name="email" placeholder="Masukan Email" class="form-control mb-2">
            <input type="password" name="password" required placeholder="Masukan Password" class="form-control mb-2">
            <button type="submit" class="btn btn-sm btn-secondary ">Confirm</button>
        </form>
    </div>
    
</body>
</html>





