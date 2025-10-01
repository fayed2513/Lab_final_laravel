<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>Welcome to dirty book mother fuckers</h1>

@foreach ($books as $book)
    <div>
        <h2>{{ $book->title }}</h2>
        <p>{{ $book->author }}</p>
    </div>
@endforeach
</body>
</html>