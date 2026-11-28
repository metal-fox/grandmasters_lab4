@extends('layouts.guest')
@section('title', 'Новый пароль')
@section('heading', 'Новый пароль')

@section('form')
    <form method="POST" action="{{ route('password.store') }}" class="needs-validation" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="username">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Новый пароль</label>
            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" minlength="8" required autocomplete="new-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Повторите пароль</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" minlength="8" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-accent">Сохранить пароль</button>
    </form>
@endsection
