<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Dashboard Admin</a>
    <div class="d-flex">
      <span class="navbar-text me-3">Halo, {{ Auth::user()->name }}</span>
      <form method="POST" action="{{ route('logout') }}">@csrf
        <button class="btn btn-outline-light btn-sm">Logout</button>
      </form>
    </div>
  </div>
</nav>
<div class="container mt-5">
  <div class="card shadow">
    <div class="card-body">
      <h3>Panel Admin</h3>
      <p>Konten khusus admin di sini.</p>
    </div>
  </div>
</div>
</body>
</html>
