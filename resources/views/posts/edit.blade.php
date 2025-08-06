@extends('layouts.app')

@section('content')
    <h1>Editar Post</h1>
    <form method="POST" action="{{ route('posts.update', $post) }}">
        @csrf
        @method('PUT')
        <input type="text" name="title" value="{{ $post->title }}"><br>
        <textarea name="content">{{ $post->content }}</textarea><br>
        <button type="submit">Actualizar</button>
    </form>
@endsection
