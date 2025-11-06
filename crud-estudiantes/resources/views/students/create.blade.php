@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Registrar nuevo estudiante</h2>

<form action="{{ route('students.store') }}" method="POST" class="space-y-4">
    @csrf
    <div>
        <label class="block font-semibold">Nombre:</label>
        <input type="text" name="name" class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label class="block font-semibold">Correo:</label>
        <input type="email" name="email" class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label class="block font-semibold">Carrera:</label>
        <select name="career_id" class="w-full border p-2 rounded" required>
            <option value="">Seleccione una carrera</option>
            @foreach ($careers as $career)
                <option value="{{ $career->id }}">{{ $career->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block font-semibold">Semestre:</label>
        <input type="number" name="semester" min="1" max="12" class="w-full border p-2 rounded" required>
    </div>

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Guardar</button>
    <a href="{{ route('students.index') }}" class="text-gray-600 ml-3 hover:underline">Cancelar</a>
</form>
@endsection
