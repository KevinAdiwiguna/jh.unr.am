<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Author extends Model
{
    protected $fillable = ['name', 'normalized_name'];

    /**
     * @return BelongsToMany<Publication, $this>
     */
    public function publications(): BelongsToMany
    {
        return $this->belongsToMany(Publication::class)
            ->withPivot('position')
            ->withTimestamps();
    }

    public static function findOrCreateByName(string $name): self
    {
        return static::query()->firstOrCreate(
            ['normalized_name' => mb_strtolower(trim($name))],
            ['name' => trim($name)],
        );
    }
}
