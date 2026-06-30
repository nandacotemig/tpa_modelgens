<form action="{{ route('albums.store') }}" method="POST">
    @csrf
    <label for="title">Título do Álbum:</label>
    <input type="text" name="title" id="title" required>

    <label for="artist_id">Artista:</label>
    <select name="artist_id" id="artist_id" required>
        <option value="">Selecione um artista</option>
        @foreach($artists as $artist)
            <option value="{{ $artist->id }}">{{ $artist->name }}</option>
        @endforeach
    </select>

    <button type="submit">Salvar Álbum</button>
</form>
