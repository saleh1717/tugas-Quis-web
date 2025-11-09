<!DOCTYPE html>
<html>
<head>
  <title>EduFun</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="{{ route('home') }}">EduFun</a>
      <div class="navbar-nav">
        <a class="nav-link" href="{{ route('home') }}">Home</a>
        <a class="nav-link" href="{{ route('category') }}">Category</a>
        <a class="nav-link" href="{{ route('writers') }}">Writers</a>
        <a class="nav-link" href="{{ route('about') }}">About Us</a>
      </div>
    </div>
  </nav>

  <div class="container mt-4">
    @yield('content')
  </div>
</body>
</html>
