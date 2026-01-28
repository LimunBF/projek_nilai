<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? 'Aplikasi Nilai' }}</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css"/>
    </head>
    <body>
        <main class="container">
            <nav>
                <ul>
                    <li><strong>Aplikasi Nilai</strong></li>
                </ul>
                <ul>
                    <li><a href="{{ route('classrooms.index') }}">Manajemen Kelas</a></li>
                    <li><a href="{{ route('subjects.index') }}">Manajemen Mapel</a></li>
                    </ul>
            </nav>

            {{ $slot }}
        </main>
    </body>
</html>