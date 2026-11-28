<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class Grandmaster extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'country',
        'birth_date',
        'max_rating',
        'tournament',
        'result',
        'image',
    ];

    protected function birthDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value ? Carbon::parse($value) : null,
            set: fn ($value) => $value ? Carbon::parse($value)->format('Y-m-d') : null,
        );
    }

    /**
     * Пользователь, который добавил гроссмейстера.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Проверка прав на уровне модели: замыкания (closures) на событиях Eloquent.
     * Даже если контроллер забудет проверить права, модель не даст изменить чужой объект.
     * Проверки выполняются только для вошедшего пользователя:
     * в консоли (tinker, сидеры) пользователя нет, и там изменения разрешены.
     */
    protected static function booted(): void
    {
        static::creating(function (Grandmaster $grandmaster) {
            if (Auth::check()) {
                Gate::authorize('create-grandmaster');
                // Записываем ID пользователя, который добавил объект
                $grandmaster->user_id ??= Auth::id();
            }
        });

        static::updating(function (Grandmaster $grandmaster) {
            if (Auth::check()) {
                Gate::authorize('update-grandmaster', $grandmaster);
            }
        });

        static::deleting(function (Grandmaster $grandmaster) {
            if (Auth::check()) {
                Gate::authorize(
                    $grandmaster->isForceDeleting() ? 'force-delete-grandmaster' : 'delete-grandmaster',
                    $grandmaster
                );
            }
        });

        static::restoring(function (Grandmaster $grandmaster) {
            if (Auth::check()) {
                Gate::authorize('restore-grandmaster', $grandmaster);
            }
        });

        // После удаления без возврата удаляем и файл картинки
        static::forceDeleted(function (Grandmaster $grandmaster) {
            if ($grandmaster->image) {
                Storage::disk('public')->delete($grandmaster->image);
            }
        });
    }
}
