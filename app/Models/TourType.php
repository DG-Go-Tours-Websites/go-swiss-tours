<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourType extends Model
{
    use \App\Concerns\LogsActivity;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];

    public function packages(): HasMany
    {
        return $this->hasMany(Package::class);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort')->orderBy('name');
    }

    /** "Inclusions" (Admin > Tour types, one per line) as a list. */
    public function inclusionList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->inclusions))));
    }
}
