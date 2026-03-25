@props([
    'title' => 'Laracast'
])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    <style>
        .card{
            background-color: beige;
            margin: auto;
            align-items: center;
            padding: 10px;
        }

        .max-width-400{
            max-width: 400px;
        }
    </style>
</head>

<body>
    <nav>
        <a href="/">Home</a>
        <a href="/about-us">About Us</a>
        <a href="/contact-us">Contact Us</a>
    </nav>
    {{ $slot }}
</body>

</html>
