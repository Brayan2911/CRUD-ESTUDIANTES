@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4">Editar carrera</h2>

<form action="{{ route('careers.update', $career) }}" method="POST" class="space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label class="block font-semibold">Nombre de la carrera:</label>
        <input type="text" name="name" value="{{ $career->name }}" class="w-full border p-2 rounded" required>
    </div>

    <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Actualizar</button>
    <a href="{{ route('careers.index') }}" class="text-gray-600 ml-3 hover:underline">Cancelar</a>
</form>
@endsection
