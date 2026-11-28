@extends('layouts.app')

@section('title', 'Гроссмейстеры — '.$user->name)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="mb-0">
            {{ $user->name }}
            @if ($user->is_admin)
                <span class="badge text-bg-warning fs-6 align-middle">админ</span>
            @endif
        </h1>
        <span class="text-muted">{{ '@'.$user->username }}</span>
    </div>

    {{-- Навигация по пользователям --}}
    <nav class="btn-group">
        @if ($previous)
            <a href="{{ route('users.show', $previous) }}" class="btn btn-outline-secondary">← {{ '@'.$previous->username }}</a>
        @endif
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Все пользователи</a>
        @if ($next)
            <a href="{{ route('users.show', $next) }}" class="btn btn-outline-secondary">{{ '@'.$next->username }} →</a>
        @endif
    </nav>
</div>

<h2 class="h4 mb-3">Гроссмейстеры ({{ $grandmasters->count() }})</h2>

@if ($grandmasters->isEmpty())
    <p class="text-muted">Пользователь пока никого не добавил.</p>
@else
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-4 row-cols-xxl-5 g-4">
        @foreach ($grandmasters as $grandmaster)
            @include('grandmasters._card')
        @endforeach
    </div>
@endif

{{-- Удалённые объекты видят сам пользователь и администратор --}}
@can('view-trashed', $user)
    <h2 class="h4 mt-5 mb-3">Удалённые ({{ $trashed->count() }})</h2>

    @if ($trashed->isEmpty())
        <p class="text-muted">Удалённых объектов нет.</p>
    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-4 row-cols-xxl-5 g-4">
            @foreach ($trashed as $grandmaster)
                @include('grandmasters._trashed_card')
            @endforeach
        </div>
    @endif
@endcan
@endsection
