@extends('layouts.guest')
@section('title', 'Подтверждение email')
@section('heading', 'Подтвердите email')

@section('form')
    <p class="text-muted">Мы отправили письмо со ссылкой для подтверждения адреса. Если письмо не пришло, отправим ещё раз.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">Новая ссылка отправлена на ваш email.</div>
    @endif

    <div class="d-flex justify-content-between align-items-center">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-accent">Отправить ещё раз</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link">Выйти</button>
        </form>
    </div>
@endsection
