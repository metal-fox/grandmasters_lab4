@extends('layouts.app')

@section('title', 'Все гроссмейстеры')

@section('content')
<h1 class="mb-4">Все гроссмейстеры</h1>

<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-4 row-cols-xxl-5 g-4">
    @foreach ($grandmasters as $grandmaster)
        @include('grandmasters._card')
    @endforeach
</div>

@if ($grandmasters->isEmpty())
    <p>Объектов пока нет.</p>
@endif
@endsection
