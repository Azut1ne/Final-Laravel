<h1>Games List</h1>

<a href="{{ route('games.create') }}">Add Game</a>

@foreach($games as $game)
    <p>
        {{ $game->title }} - {{ $game->genre }}

        <a href="{{ route('games.edit', $game->id) }}">Edit</a>

        <form action="{{ route('games.destroy', $game->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </p>
@endforeach