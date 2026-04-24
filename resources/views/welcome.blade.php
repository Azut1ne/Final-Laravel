<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-light">

<!-- TOP RIGHT NAV -->
<div class="d-flex justify-content-end p-3">
    <a href="/about" class="btn btn-outline-light btn-sm">
        About Us
    </a>
</div>

<!-- CENTER CONTENT -->
<div class="d-flex align-items-center justify-content-center vh-100">

    <div class="text-center">

        <h1 class="mb-4">🎮 Code Quest Dashboard</h1>

        <p class="mb-5">
            Welcome to the Game Management System
        </p>

        <a href="{{ route('games.index') }}" class="btn btn-primary btn-lg">
            View Games
        </a>

    </div>

</div>

</body>
</html>