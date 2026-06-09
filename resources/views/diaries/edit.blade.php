<x-layout>
    <x-slot:title>rediģē dienasgrāmatu</x-slot:title>
    <h1>rediģē uzdevumu</h1>
    <form method="POST" action="/todos/{{ $diaries->id }}">
        @csrf
        @method('PUT')
        <lable>
            <input name="title" {{ old("title", $diaries->title) }}>
                @error("title")
                    <p>{{ $message }}</p>
                @enderror
                <textarea name="body" {{ old("body", $diaries->body) }}>
                @error("body")
                    <p>{{ $message }}</p>
                @enderror
                <button>Saglabāt</button>
            </input>
        </lable>
    </form>
</x-layout>