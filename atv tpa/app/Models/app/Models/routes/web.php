use App\Http\Controllers\ArtistController;
use App\Http\Controllers\AlbumController;
use App\Models\Artist;

// Página Inicial
Route::get('/', function () {
    return view('welcome'); // Adicione o link aqui
});

// Rotas de Artistas
Route::get('/artists/create', [ArtistController::class, 'create'])->name('artists.create');
Route::post('/artists', [ArtistController::class, 'store'])->name('artists.store');

// Rota do Formulário de Álbuns (atualizada para carregar artistas)
Route::get('/albums/create', [AlbumController::class, 'create'])->name('albums.create');
Route::post('/albums', [AlbumController::class, 'store'])->name('albums.store');
