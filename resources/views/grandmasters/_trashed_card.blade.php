{{-- Карточка мягко удалённого гроссмейстера. Восстановить или удалить навсегда может только администратор. --}}
<div class="col">
    <div class="card h-100 shadow-sm grandmaster-card border border-danger opacity-75">
        @if ($grandmaster->image)
            <img src="{{ asset('storage/' . $grandmaster->image) }}" class="card-img-top" alt="{{ $grandmaster->name }}">
        @endif
        <div class="card-body d-flex flex-column">
            <span class="badge text-bg-danger align-self-start mb-2">Удалён {{ $grandmaster->deleted_at->format('d.m.Y H:i') }}</span>
            <h2 class="card-title h5">{{ $grandmaster->name }}</h2>
            <p class="mb-1"><strong>Страна:</strong> {{ $grandmaster->country }}</p>
            <p class="mb-3"><strong>Рейтинг:</strong> {{ $grandmaster->max_rating }}</p>

            <div class="mt-auto d-grid gap-2">
                @can('restore-grandmaster', $grandmaster)
                    <form action="{{ route('grandmasters.restore', $grandmaster) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success w-100">Восстановить</button>
                    </form>
                @endcan

                @can('force-delete-grandmaster', $grandmaster)
                    <form action="{{ route('grandmasters.force-delete', $grandmaster) }}" method="POST" onsubmit="return confirm('Удалить навсегда? Вернуть объект будет нельзя.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100">Удалить навсегда</button>
                    </form>
                @endcan

                @cannot('restore-grandmaster', $grandmaster)
                    <p class="small text-muted mb-0">Восстановить объект может администратор.</p>
                @endcannot
            </div>
        </div>
    </div>
</div>
