<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <ul class="list-group">
        @foreach ($films as $film)
            <li class="list-group-item">{{ $loop->iteration }}. {{ $film->title }}--{{ $film->genre }}
                --{{ $film->director }}--{{ $film->release_date }}
                --{{ $film->duration }}</li>
        @endforeach
    </ul>

</x-app>


<!DOCTYPE html>
<html>

<head>
    <title>Daftar Film</title>
</head>

<body>
    <h1>Daftar Film</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Genre</th>
            <th>Director</th>
            <th>Release Date</th>
            <th>Duration</th>
        </tr>
        @foreach ($films as $film)
            <tr>
                <td>{{ $film->id }}</td>
                <td>{{ $film->title }}</td>
                <td>{{ $film->genre }}</td>
                <td>{{ $film->director }}</td>
                <td>{{ $film->release_date }}</td>
                <td>{{ $film->duration }}</td>
            </tr>
        @endforeach
    </table>
</body>

</html>
