
@extends('layouts.app')

@section('title', $post->title)

@section('content')
    

    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h3 card-title"> {{$post->title}} </h1>
            <p class="text-muted smail">Por {{$post->author}} , {{$post->created_at}} </p>
            <hr>
            <p class="card-text" style="white-space: pre-line;"> {{$post->content}} </p>
        </div>
    </div>

    <div class="card-footer d-flex gap-2">

        <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary btn-sm">Volver a las notas</a>

        @auth
        @if ((int) auth()->id() === (int) $post->user_id)
            <a href="{{ route('posts.edit', $post->id) }} " class="btn btn-warning btn-sm">Editar</a><br>

            <form action="{{ route('posts.destroy', $post->id) }}" method="post" class="m-0"
                onsubmit="return confirm('¿Seguro que quieres eliminar esta nota?')">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
            </form>
        @endif
    @endauth
    </div>
    
@endsection