@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Editar estudiante</h2>

<form action="{{ route('students.update', $student) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label class="block font-semibold">Nombre:</label>
        <input type="text" name="name" value="{{ $student->name }}" class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label class="block font-semibold">Correo:</label>
        <input type="email" name="email" value="{{ $student->email }}" class="w-full border p-2 rounded" required>
    </div>

    <div>
        <label class="block font-semibold">Carrera:</label>
        <select name="career_id" class="w-full border p-2 rounded" required>
            @foreach ($careers as $career)
                <option value="{{ $career->id }}" @if($student->career_id == $career->id) selected @endif>
                    {{ $career->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block font-semibold">Semestre:</label>
        <input type="number" name="semester" value="{{ $student->semester }}" min="1" max="12" class="w-full border p-2 rounded" required>
    </div>

    <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Actualizar</button>
    <a href="{{ route('students.index') }}" class="text-gray-600 ml-3 hover:underline">Cancelar</a>
</form>
@endsection
