@extends('layouts.app')

@section('title', 'Пользователи')

@section('content')
<h1 class="mb-4">Пользователи</h1>

<div class="list-group shadow-sm">
    @foreach ($users as $user)
        <a href="{{ route('users.show', $user) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
            <div>
                <strong>{{ $user->name }}</strong>
                <span class="text-muted ms-1">{{ '@'.$user->username }}</span>
                @if ($user->is_admin)
                    <span class="badge text-bg-warning ms-1">админ</span>
                @endif
                @if ($user->id === Auth::id())
                    <span class="badge text-bg-info ms-1">это вы</span>
                @endif
            </div>
            <span class="badge text-bg-secondary rounded-pill" title="Гроссмейстеров">{{ $user->grandmasters_count }}</span>
        </a>
    @endforeach
</div>
@endsection
