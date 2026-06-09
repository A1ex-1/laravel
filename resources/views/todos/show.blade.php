
    <x-layout>
        <x-slot:title>
            {{ $todo->content }}
        </x-slot:title>
        <h1>{{ $todo->content }}</h1>

        <p>Izpildīts: {{$todo->compleated ? "Jā": "Nē"}}</p>
        <a href="/todos/{{$todo->id}}/edit">edit</a>
    </x-layout>
