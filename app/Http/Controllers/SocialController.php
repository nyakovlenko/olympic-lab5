<?php
namespace App\Http\Controllers;
use App\Models\Friendship;
use App\Models\OlympicGame;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class SocialController extends Controller {
    public function comment(Request $request, OlympicGame $olympicGame) {
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);
        $olympicGame->comments()->create(['body' => $data['body'], 'user_id' => $request->user()->id]);
        return back()->with('success', 'Комментарий добавлен');
    }
    public function add(Request $request, User $user) {
        abort_if($request->user()->id === $user->id, 422);
        DB::transaction(fn () => Friendship::firstOrCreate(['user_id' => $request->user()->id, 'friend_id' => $user->id]));
        return back()->with('success', 'Друг добавлен. Дружба взаимная.');
    }
    public function remove(Request $request, User $user) {
        DB::transaction(function () use ($request, $user) {
            Friendship::where('user_id', $request->user()->id)->where('friend_id', $user->id)->first()?->delete();
        });
        return back()->with('success', 'Дружба удалена');
    }
    public function friends(Request $request) {
        return view('olympic-games.users', ['users' => $request->user()->friends()->orderBy('name')->get(), 'friendsOnly' => true]);
    }
    public function feed(Request $request) {
        $games = OlympicGame::with('user')->whereIn('user_id', $request->user()->friends()->select('users.id'))->latest()->orderByDesc('id')->paginate(12);
        return view('social.feed', compact('games'));
    }
}
