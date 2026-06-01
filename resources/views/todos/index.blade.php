<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>eicamie uzdevumi</title>
</head>
<body>
  <h3><x-navigation></x-navigation></h3>
    
    <h1>Visi veicamie uzdevumi</h1>

    
<ul>
  @foreach ($todos as $todo)
    <li>{{ $todo->content }}</li>
  @endforeach
  <li><a href="/todos/{{ $todo->id }}">{{ $todo->content }}</a></li>
</ul>
</body>
</html>