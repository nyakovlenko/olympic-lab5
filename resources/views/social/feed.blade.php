@extends('layouts.app')
@section('content')
<h1 class="page-title">Лента друзей</h1>
<p class="page-subtitle">Новые Олимпиады друзей — сначала последние добавленные.</p>
<div class="row g-4">
@forelse($games as $game)
<div class="col-md-6 col-lg-4"><article class="card h-100 card-custom">
<img class="card-img-top" src="{{ $game->image_url }}" alt="{{ $game->city }}">
<div class="card-body"><h2 class="h5">{{ $game->city }}, {{ $game->year }}</h2>
<p>{{ $game->card_text }}</p><p class="small text-muted">Автор: <a href="{{ route('users.games', $game->user->username) }}">{{ $game->user->name }}</a> · {{ $game->created_at?->format('d.m.Y H:i') }}</p>
<a class="btn btn-dark" href="{{ route('olympic-games.show', $game) }}">Подробнее и комментарии</a></div></article></div>
@empty <p>Лента пока пуста. <a href="{{ route('users.index') }}">Найдите друзей</a>.</p> @endforelse
</div><div class="mt-4">{{ $games->links('pagination::bootstrap-5') }}</div>
@endsection
