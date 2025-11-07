<x-layout>
    <h1>Tea Details</h1>
    <ul>
        <li>id - {{ $teas['id'] }}</li>
        <li>Name - {{ $teas['name'] }}</li>
        <li>Price - {{ $teas['price'] }}</li>
    </ul>
    <a href="/teas" class="bg-orange-500 rounded-xl m-4 p-2">Go Back</a>
</x-layout>