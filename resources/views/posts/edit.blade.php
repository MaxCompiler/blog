@extends('layouts.app')

@section('title', 'Editar nota')

@section('content')

    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h3 mb-4">Editar nota</h1>

            <form action="{{ route('posts.update', $post->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="titulo" class="form-label">Titulo</label>
                    <input type="text" id="titulo" name="title" class="form-control" @error('title') is-invalid @enderror 
                    value="{{ old('title', $post->title) }}">
                    @error('titulo')
                        <div class="invalid-feedback"> {{$message}} </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="contenido" class="form-label">Contenido</label><br>
                    <textarea name="content" class="form-control" id="contenido" rows="6" @error('title') is-invalid @enderror >{{ old('content', $post->content) }} </textarea>
                    @error('content')
                        <div class="invalid-feedback"> {{$message}} </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('posts.show', $post->id) }}" class="btn btn-outline-secondary"> Cancelar</a>
            </form>
        </div>
    </div>

@endsection
