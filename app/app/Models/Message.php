<?php

namespace App\Models;

use App\Enums\MessageOwner;
use App\Events\MessageSent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Message extends Model
{
    use HasFactory;
    protected $fillable = [
        'body',
        'owner',
        'writer_id',
        'question_id',
        'parent_id',
        'user_id',
    ];


    protected static function booted(): void
    {
        static::created(function (Message $message) {
            event(new MessageSent($message));
        });
    }

    protected function casts(): array
    {
        return [
            'owner' => MessageOwner::class,
        ];
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function writer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'writer_id');
    }
}
