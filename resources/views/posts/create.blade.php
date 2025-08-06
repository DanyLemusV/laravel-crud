@extends('layouts.app')

@section('content')
    <h1>Crear Post</h1>
    <form method="POST" action="{{ route('posts.store') }}">
        @csrf
        <input type="text" name="title" placeholder="Título"><br>
        <textarea name="content" placeholder="Contenido"></textarea><br>
        <button type="submit">Guardar</button>
    </form>
@endsection
