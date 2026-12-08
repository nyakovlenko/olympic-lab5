@extends('layouts.app')
@section('content')
<div class="card p-4 mx-auto" style="max-width:480px"><h1 class="h3">Вход</h1><form method="POST" action="{{ route('login') }}">@csrf
<label class="form-label mt-3" for="email">Email</label><input class="form-control" id="email" name="email" type="email" required value="{{ old('email') }}">@error('email')<div class="text-danger">{{ $message }}</div>@enderror
<label class="form-label mt-3" for="password">Пароль</label><input class="form-control" id="password" name="password" type="password" required >@error('password')<div class="text-danger">{{ $message }}</div>@enderror
<label class="mt-3"><input type="checkbox" name="remember" value="1"> Запомнить меня</label><button class="btn btn-primary w-100 mt-3">Войти</button></form></div>
@endsection