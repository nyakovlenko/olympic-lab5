<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class OlympicGame extends Model
{
    use SoftDeletes;

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    { return $this->belongsTo(User::class); }

    public function comments() { return $this->hasMany(Comment::class); }

    protected static function booted(): void
    {
        static::creating(function (self $game) {
            \Illuminate\Support\Facades\Gate::authorize('create-game');
            $game->user_id = auth()->id();
        });
        static::updating(function (self $game) {
            \Illuminate\Support\Facades\Gate::authorize($game->isDirty('deleted_at') && $game->getOriginal('deleted_at') !== null ? 'restore-game' : 'manage-game', $game);
            abort_if($game->isDirty('user_id'), 403);
        });
        static::deleting(fn(self $game) => \Illuminate\Support\Facades\Gate::authorize($game->isForceDeleting() ? 'purge-game' : 'manage-game', $game));
        static::restoring(fn(self $game) => \Illuminate\Support\Facades\Gate::authorize('restore-game', $game));
    }

    protected $fillable = [
        'city', 'year', 'card_type', 'card_text', 'full_title', 'image_path',
        'start_date', 'end_date', 'stadium', 'countries_count',
        'athletes_count', 'sports', 'medal_winner', 'facts', 'header_theme',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date'   => 'date',
            'facts'      => 'array',
        ];
    }

    // ---- мутаторы (запись в БД) ----

    protected function startDate(): Attribute
    {
        return Attribute::make(set: fn ($value) => Carbon::parse($value)->toDateString());
    }

    protected function endDate(): Attribute
    {
        return Attribute::make(set: fn ($value) => Carbon::parse($value)->toDateString());
    }

    protected function city(): Attribute
    {
        return Attribute::make(set: fn ($value) => trim($value));
    }

    // ---- аксессоры (чтение) ----

    protected function datesLabel(): Attribute
    {
        return Attribute::make(get: fn () =>
            $this->start_date->translatedFormat('j F') . ' – ' . $this->end_date->translatedFormat('j F Y')
        );
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::make(get: fn () => $this->image_path
            ? Storage::disk('public')->url($this->image_path)
            : 'https://placehold.co/600x500?text=No+image'
        );
    }
}
