<x-layout>
    
    <h1>Visi dienasgramatu ieraksti</h1>

    
<ul>
  @foreach ($diaries as $diary)
    <li><a href="/diaries/{{ $diary->id }}">{{ $diary->body }}</a></li>
  @endforeach
</ul>
</x-layout>