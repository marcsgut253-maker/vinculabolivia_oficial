@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Editar Trabajo</h1>

    <form action="{{ route('job-posts.update', $job) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="title" value="{{ $job->title }}"
            class="w-full border p-2 mb-4">

        <input type="text" name="company" value="{{ $job->company }}"
            class="w-full border p-2 mb-4">

        <textarea name="description"
            class="w-full border p-2 mb-4">{{ $job->description }}</textarea>

        <button class="bg-yellow-500 text-white px-4 py-2 rounded">
            Actualizar
        </button>
    </form>
</div>

@endsection