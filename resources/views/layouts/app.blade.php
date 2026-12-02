<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Healthcare Management')</title>

    {{-- USE INSTEAD OF CSS LINKS :: Pulls css for assets of the page from the app.css page in the resources folder --}}
    @vite(['resources/css/app.css', 'resources/js/app.ts'])
    @inertiaHead
</head>

<body>

    @inertia

</body>
</html>
