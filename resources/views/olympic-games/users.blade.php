@extends('layouts.app')
@section('content')
<h1 class="page-title">{{ ($friendsOnly ?? false) ? 'Мои друзья' : 'Пользователи' }}</h1>
@php $friendIds = auth()->user()->friends()->pluck('users.id')->all(); @endphp
<div class="list-group">
@forelse($users as $user)
<div class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">
<a href="{{ route('users.games', $user->username) }}">{{ $user->name }} — {{ $user->username }} @if($user->is_admin) (Администратор) @endif @if(in_array($user->id, $friendIds)) <span class="badge bg-success">Друг</span> @endif</a>
@include('social.friend-button')
</div>
@empty <p>Пока нет друзей.</p> @endforelse
</div>
@endsection
