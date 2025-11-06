@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Listado de Estudiantes</h2>

<a href="{{ route('students.create') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">+ Nuevo estudiante</a>

<table class="w-full mt-4 border-collapse border border-gray-300">
    <thead>
        <tr class="bg-gray-200">
            <th class="border p-2">ID</th>
            <th class="border p-2">Nombre</th>
            <th class="border p-2">Correo</th>
            <th class="border p-2">Carrera</th>
            <th class="border p-2">Semestre</th>
            <th class="border p-2">Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($students as $student)
        <tr>
            <td class="border p-2">{{ $student->id }}</td>
            <td class="border p-2">{{ $student->name }}</td>
            <td class="border p-2">{{ $student->email }}</td>
            <td class="border p-2">{{ $student->career->name }}</td>
            <td class="border p-2">{{ $student->semester }}</td>
            <td class="border p-2 space-x-2">
                <a href="{{ route('students.edit', $student) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">Editar</a>
                <form action="{{ route('students.destroy', $student) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
