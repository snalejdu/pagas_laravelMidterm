<!DOCTYPE html>
<html>
<head>
    <title>Midterm Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ url('/') }}">Midterm Demo</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav">
        <li class="nav-item"><a href="{{ route('posts.index') }}" class="nav-link">Posts</a></li>
        <li class="nav-item"><a href="{{ route('posts.create') }}" class="nav-link">Add Post</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>
</body>
</html>
