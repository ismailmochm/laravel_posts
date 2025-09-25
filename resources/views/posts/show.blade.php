@extends('layouts.app')

@section('content')
<h3>{{ $post->title }}</h3>
<p>{{ $post->body }}</p>

<a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
<a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">Edit</a>
@endsection
