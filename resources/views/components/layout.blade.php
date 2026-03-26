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
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        .card{
            padding: 10px;
        }

        .max-width-400{
            max-width: 400px;
        }
    </style>
</head>

<body>
    {{ $slot }}
</body>

</html>
