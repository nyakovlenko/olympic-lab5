@extends('layouts.app')
@section('content')
<div class="card p-4 mx-auto" style="max-width:480px"><h1 class="h3">Регистрация</h1><form method="POST" action="{{ route('register') }}">@csrf
<label class="form-label mt-3" for="name">Имя</label><input class="form-control" id="name" name="name" type="text" required value="{{ old('name') }}">@error('name')<div class="text-danger">{{ $message }}</div>@enderror
<label class="form-label mt-3" for="username">Username</label><input class="form-control" id="username" name="username" type="text" required value="{{ old('username') }}">@error('username')<div class="text-danger">{{ $message }}</div>@enderror
<label class="form-label mt-3" for="email">Email</label><input class="form-control" id="email" name="email" type="email" required value="{{ old('email') }}">@error('email')<div class="text-danger">{{ $message }}</div>@enderror
<label class="form-label mt-3" for="password">Пароль</label><input class="form-control" id="password" name="password" type="password" required >@error('password')<div class="text-danger">{{ $message }}</div>@enderror
<label class="form-label mt-3" for="password_confirmation">Повторите пароль</label><input class="form-control" id="password_confirmation" name="password_confirmation" type="password" required >@error('password_confirmation')<div class="text-danger">{{ $message }}</div>@enderror
<button class="btn btn-primary w-100 mt-3">Зарегистрироваться</button></form></div>
@endsection