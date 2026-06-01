<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{ asset("style.css") }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? "Uzdevumi un dienasgrāmata" }}</title>
</head>
<body>
    <x-layout>
        <x-slot:title>
            {{ $todo->content }}
        </x-slot:title>
        <h1>{{ $todo->content }}</h1>
    </x-layout>
</body>
</html>