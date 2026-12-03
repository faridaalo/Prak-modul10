<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku</title>
</head>
<body>

    <h1>Daftar Buku</h1>

    <p>
        Selamat datang, {{ auth()->user()->name }}!
    </p>

    <!-- Form Logout -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar (Logout)</button>
    </form>

    <hr>

    <!-- Daftar Buku -->
    <h2>Data Buku</h2>

    @if(isset($bukus) && $bukus->count() > 0)

        <table border="1" cellpadding="8">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                </tr>
            </thead>

            <tbody>
                @foreach($bukus as $buku)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $buku->kode }}</td>
                        <td>{{ $buku->judul }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @else

        <p>Belum ada data buku.</p>

    @endif

</body>
</html>