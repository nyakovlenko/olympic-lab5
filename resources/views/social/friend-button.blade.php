@if(auth()->id() !== $user->id)
    @if(in_array($user->id, $friendIds))
        <form method="POST" action="{{ route('friends.remove', $user) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Удалить из друзей</button></form>
    @else
        <form method="POST" action="{{ route('friends.add', $user) }}">@csrf<button class="btn btn-primary btn-sm">Добавить в друзья</button></form>
    @endif
@endif
