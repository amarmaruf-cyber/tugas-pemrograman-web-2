<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <ul class="list-group">
        @foreach ($films as $film)
            <li class="list-group-item">{{ $loop->iteration }}.{{ $film->title }}--{{ $film->genre }}
                --{{ $film->director }}--{{ $film->release_date }}
                --{{ $film->duration }}</li>
        @endforeach
    </ul>

</x-app>
