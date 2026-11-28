@extends('layouts.app')
@section('title', $grandmaster->name)
@section('content')
<div class="modal d-block position-static" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content shadow">
            <div class="modal-header"><h1 class="modal-title fs-4">{{ $grandmaster->name }}</h1></div>
            <div class="modal-body">
                @if ($grandmaster->image)
                    <img src="{{ asset('storage/' . $grandmaster->image) }}" class="img-fluid rounded detail-image mb-4" alt="{{ $grandmaster->name }}">
                @endif
                <p><strong>Страна:</strong> {{ $grandmaster->country }}</p>
                <p><strong>Дата рождения:</strong> {{ $grandmaster->birth_date?->format('d.m.Y') }}</p>
                <p><strong>Максимальный рейтинг:</strong> {{ $grandmaster->max_rating }}</p>
                <p><strong>Турнир:</strong> {{ $grandmaster->tournament }}</p>
                <p><strong>Результат:</strong> {{ $grandmaster->result }} очков</p>
                <p class="mb-0"><strong>Добавил:</strong>
                    @if ($grandmaster->user)
                        <a href="{{ route('users.show', $grandmaster->user) }}">{{ $grandmaster->user->name }} ({{ '@'.$grandmaster->user->username }})</a>
                    @else
                        —
                    @endif
                </p>
            </div>
            <div class="modal-footer">
                @can('update-grandmaster', $grandmaster)
                    <a href="{{ route('grandmasters.edit', $grandmaster) }}" class="btn btn-accent">Редактировать</a>
                @endcan
                <a href="{{ url()->previous() === url()->current() ? route('grandmasters.index') : url()->previous() }}" class="btn btn-secondary">Назад</a>
            </div>
        </div>
    </div>
</div>
@endsection
