<html>
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="card">
        <div class="card-header">
            <input type="search" name="search">
        </div>
        <div class="card-body mx-4">
            @foreach ($barang as $bar)
                <div class="container">
                    <div class="card-header">
                        <img src="{{ asset('./storage/barang') }}" alt="">
                    </div>
                    <div class="card-body">
                        <h3>{{$bar->name}}</h3>
                        <p>{{$bar->description}}</p>
                        <h4><b>{{$bar->stock}}</b></h4>
                        <h4><b>{{$bar->price_per_day}}</b></h4>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>