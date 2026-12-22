<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Layanan Surat Akademik')</title>
</head>
<body>
    <header>
        <h1>Layanan Surat Akademik</h1>
        @auth
            <p>Masuk sebagai {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
            <nav>
                <a href="{{ route('permintaan.index') }}">Daftar permintaan</a>
                @if (auth()->user()->role === 'pemohon')
                    <a href="{{ route('permintaan.create') }}">Ajukan surat</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Keluar</button>
                </form>
            </nav>
        @endauth
    </header>

    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <main>
        @yield('content')
    </main>
</body>
</html>
