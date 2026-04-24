<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Game</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .card {
            transition: 0.3s;
        }
        .card:hover {
            transform: scale(1.02);
        }
    </style>
</head>

<body class="bg-dark text-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-black px-3">
    <span class="navbar-brand">✏️ Edit Game</span>

    <a href="{{ route('games.index') }}" class="btn btn-light btn-sm">
        Back
    </a>
</nav>

<!-- FORM -->
<div class="container d-flex justify-content-center align-items-center vh-100">

    <div class="card bg-secondary text-light shadow p-4" style="width: 400px;">

        <h3 class="text-center mb-4">Update Game</h3>

        <form method="POST" action="{{ route('games.update', $game->id) }}"
              onsubmit="return confirm('Save changes to this game?')">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- TITLE -->
            <div class="mb-3">
                <label class="form-label">Game Title</label>
                <input type="text" name="title" class="form-control"
                       value="{{ $game->title }}">
            </div>

            <!-- GENRE -->
            <div class="mb-3">
                <label class="form-label">Genre</label>
                <input type="text" name="genre" class="form-control"
                       value="{{ $game->genre }}">
            </div>

            <button type="submit" class="btn btn-warning w-100">
                Update Game
            </button>

        </form>

    </div>

</div>

</body>
</html>