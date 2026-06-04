<x-layout>
    <x-slot:title>edit uzdevumu</x-slot:title>
    <h1>edit uzdevumu</h1>
    <form method="POST" action="/todos/{{ $todo->id }}">
        @csrf
        <lable>
            <input name="content">
                @error("content")
                    <p>{{ $message }}</p>
                @enderror
                <button>Saglabāt</button>
            </input>
        </lable>
    </form>
    
    
</x-layout>