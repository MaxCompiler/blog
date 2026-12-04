@extends('layouts.app')

@section('title', 'Mis notas')

@section('content')
    

    <h1 class="mb-4">Mis Notas</h1>

    @forelse ($posts as $post)

    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <h2 class="h5 card-title">
                <a href="{{route('posts.show', $post->id)}}" class="text-decoration-none">
                    {{$post->title}}
                </a>
            </h2>
            <p class="card-text"> {{Str::limit($post->content , 150)}} </p>
        </div>
        <div class="card-footer text-muted smail">
            Por {{$post->author}} , {{$post->created_at}}
        </div>
    </div>

    @empty
        <p>No hay notas todavias.</p>
    @endforelse
@endsection