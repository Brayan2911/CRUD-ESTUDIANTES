<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Estudiantes</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between">
            <h1 class="font-bold text-lg">CRUD Estudiantes</h1>
            <div class="space-x-4">
                <a href="{{ route('careers.index') }}" class="hover:underline">Carreras</a>
                <a href="{{ route('students.index') }}" class="hover:underline">Estudiantes</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto mt-6 p-4 bg-white shadow-lg rounded-lg">
        @yield('content')
    </main>
</body>
</html>
