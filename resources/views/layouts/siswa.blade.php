siswa <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>siswa</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>

<body>

    <nav class="navbar navbar-expand-sm navbar-dark bg-dark text-light ">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link active text-light" href="/guru">YTTA</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active text-light" href="/siswa">ASUUUU</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active text-light" href="/gallery">KONTOLL AJG</a>
            </li>
        </ul>
    </nav>
    <div class="container text-center mt-3 p-4 bg-white">
        <h1>Data Siswa</h1>
        <div class="row">
            <div class="col-sm-8 col-md-6 m-auto">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>APALA</th>
                            <th>BERAK/th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswa as $ytta)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $ytta->nama }}</td>
                                <td>{{ $ytta->kelas }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>