<x-layout>
    <x-slot:title>rediģē uzdevumu</x-slot:title>
    <h1>rediģē uzdevumu</h1>
    <form method="POST" action="/todos/{{ $todo->id }}">
        @csrf
        @method('PUT')
        <lable>
            <input name="content" {{ old("content", $todo->content) }}>
                @error("content")
                    <p>{{ $message }}</p>
                @enderror
                <button>Saglabāt</button>
                <label>
                    Izpildīts:
                    <input name="completed" type="hidden" value="0">
                    <input name="completed" type="checkbox" value="1" {{ old("completed", $todo->completed) ? 'checked' : '' }} >   
                </label>
                @error("completed")
                    <p>{{ $message }}</p>
                @enderror
            </input>
        </lable>
    </form>
</x-layout>