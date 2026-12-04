@extends('layouts.app')

@section('title', 'Nueva Nota')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h3 mb-4">Nueva Nota</h1>
            <form action="{{ route('posts.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="titulo" class="form-label">Titulo: </label>
                    <input type="text" id="titulo" name="title" class="form-control" @error('title')is-invalid @enderror
                    value="{{ old('title') }}">
                    @error('title')
                        <div class="invalid-feedback"> {{$message}} </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="contenido" class="form-label">Contenido: </label><br>
                    <textarea name="content" class="form-control" id="contenido" rows="6" @error('content') is-invalid @enderror>
                        {{ old('content') }} </textarea>
                    @error('content')
                        <div class="invalid-feedback"> {{$message}} </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">Cancelar </a>
            </form>
        </div>
    </div>

@endsection
