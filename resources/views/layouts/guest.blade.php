{{-- Макет для страниц входа, регистрации и восстановления пароля --}}
@extends('layouts.app')

@section('content')
    <div class="form-card mx-auto">
        <h1 class="h3 mb-4">@yield('heading')</h1>
        @yield('form')
    </div>
@endsection
