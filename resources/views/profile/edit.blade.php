@extends('layouts.app')
@section('title', 'Профиль')

@section('content')
    <h1 class="mb-4">Профиль</h1>

    <div class="form-card mb-4">
        @include('profile.partials.update-profile-information-form')
    </div>

    <div class="form-card mb-4">
        @include('profile.partials.update-password-form')
    </div>

    <div class="form-card">
        @include('profile.partials.delete-user-form')
    </div>
@endsection
