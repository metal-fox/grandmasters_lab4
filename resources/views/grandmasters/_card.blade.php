{{-- Карточка гроссмейстера. Кнопки показываются только при наличии прав (@can). --}}
<div class="col">
    <div class="card h-100 shadow-sm grandmaster-card">
        @if ($grandmaster->image)
            <img src="{{ asset('storage/' . $grandmaster->image) }}" class="card-img-top" alt="{{ $grandmaster->name }}">
        @endif
        <div class="card-body d-flex flex-column">
            <span class="badge text-bg-dark align-self-start mb-2">Гроссмейстер</span>
            <h2 class="card-title h5">{{ $grandmaster->name }}</h2>
            <p class="mb-1"><strong>Страна:</strong> {{ $grandmaster->country }}</p>
            <p class="mb-1"><strong>Рейтинг:</strong> {{ $grandmaster->max_rating }}</p>
            <p class="mb-2"><strong>Результат:</strong> {{ $grandmaster->result }} очков</p>
            <p class="small text-muted mb-3">
                Добавил:
                @if ($grandmaster->user)
                    <a href="{{ route('users.show', $grandmaster->user) }}">{{ '@'.$grandmaster->user->username }}</a>
                @else
                    —
                @endif
            </p>
            <div class="mt-auto d-grid gap-2">
                <a href="{{ route('grandmasters.show', $grandmaster) }}" class="btn btn-primary">Подробнее</a>

                @can('update-grandmaster', $grandmaster)
                    <a href="{{ route('grandmasters.edit', $grandmaster) }}" class="btn btn-outline-secondary">Редактировать</a>
                @endcan

                @can('delete-grandmaster', $grandmaster)
                    <form action="{{ route('grandmasters.destroy', $grandmaster) }}" method="POST" onsubmit="return confirm('Удалить объект?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">Удалить</button>
                    </form>
                @endcan
            </div>
        </div>
    </div>
</div>
