<?php

namespace App\Providers;

use App\Models\Grandmaster;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    /**
     * Gates — правила доступа к гроссмейстерам.
     * Используются в контроллере (Gate::authorize), в маршрутах (middleware can:...),
     * в шаблонах (@can) и в модели (события Eloquent).
     */
    public function boot(): void
    {
        // 1) Создавать объекты может любой вошедший пользователь
        Gate::define('create-grandmaster', fn (User $user) => true);

        // 2) Редактировать — только автор объекта или администратор
        Gate::define('update-grandmaster', fn (User $user, Grandmaster $grandmaster) =>
            $user->is_admin || $user->id === (int) $grandmaster->user_id
        );

        // 3) Мягко удалять — только автор объекта или администратор
        Gate::define('delete-grandmaster', fn (User $user, Grandmaster $grandmaster) =>
            $user->is_admin || $user->id === (int) $grandmaster->user_id
        );

        // 4) Восстанавливать и удалять без возврата — только администратор
        Gate::define('restore-grandmaster', fn (User $user, Grandmaster $grandmaster) => $user->is_admin);
        Gate::define('force-delete-grandmaster', fn (User $user, Grandmaster $grandmaster) => $user->is_admin);

        // Видеть удалённые объекты пользователя может он сам или администратор
        Gate::define('view-trashed', fn (User $user, User $owner) =>
            $user->is_admin || $user->id === $owner->id
        );
    }
}
