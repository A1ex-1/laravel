<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Diaries</title>
</head>
<body>
    <h3><x-navigation></x-navigation></h3>
    <h1>Visi dienasgramatu ieraksti</h1>

    
<ul>
  @foreach ($diaries as $diary)
    <li>{{ $diary->body }}</li>
  @endforeach
</ul>
</body>
</html>