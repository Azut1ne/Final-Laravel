<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Game Dashboard</title>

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
    <span class="navbar-brand">🎮 Game Dashboard</span>

    <div>
        <a href="/" class="btn btn-light btn-sm">Home</a>
        <a href="{{ route('games.create') }}" class="btn btn-primary btn-sm">
            + Add Game
        </a>
    </div>
</nav>

<!-- CONTAINER -->
<div class="container my-4">

    <h2 class="mb-4">Your Games</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($games->count() > 0)

        <div class="row">

            @foreach($games as $game)

                <div class="col-md-4 mb-3">

                    <div class="card bg-secondary text-light shadow">

                        <div class="card-body">
                            <h5 class="card-title">
                                {{ $game->title }}
                            </h5>

                            <p class="card-text">
                                Genre: {{ $game->genre }}
                            </p>

                            <div class="d-flex justify-content-between">

                                <!-- EDIT -->
                                <a href="{{ route('games.edit', $game->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <!-- DELETE -->
                                <form action="{{ route('games.destroy', $game->id) }}" method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this game?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    @else

        <div class="alert alert-info">
            No games yet. Click "Add Game" to start 🎮
        </div>

    @endif

</div>

</body>
</html>