namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Artist extends Model
{
    protected $fillable = ['name'];

    // Um Artista possui VÁRIOS Álbuns
    public function albums(): HasMany
    {
        return $this->hasMany(Album::class);
    }
}
