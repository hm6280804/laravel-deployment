<x-layout>
    <ul>
        @foreach ($teas as $tea)
            <li>
                <a href="/teas/{{ $tea['id'] }}">{{ $tea['name'] }}</a>
            </li>
        @endforeach
    </ul>
</x-layout>