@extends('layouts.app')

@section('content')
    <div style="display: flex; justify-content: center; flex-direction: column; align-items: center;">
        <p>Sorry, an error occurred while fetching posts.</p>
        <p style="text-align: center;">{{ $error }}</p>
    </div>
@endsection
