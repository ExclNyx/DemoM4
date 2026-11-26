<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    use HasFactory;

    // Ditulis eksplisit: "media" sudah bentuk jamak
    protected $table = 'media';

    protected $fillable = [
        'title',
        'type',
        'genre',
        'description',
        'release_year',
        'cover_url',
    ];

    protected function casts(): array
    {
        return [
            'release_year' => 'integer',
        ];
    }

    // Pengguna yang memasukkan media ini ke koleksinya
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'media_user')->withTimestamps();
    }

    // Query scope: GET /api/media?search=solo
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, function (Builder $q) use ($keyword) {
            $q->where('title', 'like', '%' . $keyword . '%');
        });
    }
}
