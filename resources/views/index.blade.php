
@extends('layouts.app')

@section('content')
<h1 class="mb-3">All Posts</h1>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>User</th>
            <th>Created At</th>
        </tr>
    </thead>
    <tbody>
        @forelse($posts as $post)
        <tr>
            <td>{{ $post->id }}</td>
            <td>{{ $post->title }}</td>
            <td>{{ $post->user->name ?? 'Unknown' }}</td>
            <td>{{ $post->created_at->format('Y-m-d') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center">No posts found</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
