<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Praktikum</title>
</head>
<body>

    <h1>Login Praktikum</h1>

    <form method="POST" action="{{ route('login.proses') }}">
        @csrf

        <div>
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="password">Kata Sandi</label>
            <input
                type="password"
                id="password"
                name="password"
                required
            >
        </div>

        <br>

        @error('email')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <button type="submit">Masuk</button>
    </form>

</body>
</html>