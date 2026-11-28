@extends('layouts.guest')
@section('title', 'Восстановление пароля')
@section('heading', 'Восстановление пароля')

@section('form')
    <p class="text-muted">Укажите email, и мы отправим ссылку для смены пароля.</p>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="needs-validation" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('login') }}">Назад ко входу</a>
            <button type="submit" class="btn btn-accent">Отправить ссылку</button>
        </div>
    </form>
@endsection
