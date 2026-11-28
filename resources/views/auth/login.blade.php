@extends('layouts.guest')
@section('title', 'Вход')
@section('heading', 'Вход')

@section('form')
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="username">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Пароль</label>
            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-check mb-3">
            <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
            <label for="remember_me" class="form-check-label">Запомнить меня</label>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('password.request') }}">Забыли пароль?</a>
            <button type="submit" class="btn btn-accent">Войти</button>
        </div>

        <p class="mt-4 mb-0">Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
    </form>
@endsection
