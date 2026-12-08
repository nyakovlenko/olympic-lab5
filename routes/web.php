<?php
use App\Http\Controllers\OlympicGameController;
use Illuminate\Support\Facades\Route;
Route::redirect('/', '/olympic-games');
Route::middleware('auth')->group(function () {
 Route::get('/dashboard', fn()=>redirect()->route('olympic-games.index'))->name('dashboard');
 Route::get('/users', [OlympicGameController::class,'users'])->name('users.index');
 Route::get('/users/{user:username}/games', [OlympicGameController::class,'byUser'])->name('users.games');
 Route::get('/users/id/{user}/games', [OlympicGameController::class,'byUser'])->name('users.games.id');
 Route::patch('/olympic-games/{id}/restore', [OlympicGameController::class,'restore'])->name('olympic-games.restore');
 Route::delete('/olympic-games/{id}/purge', [OlympicGameController::class,'purge'])->name('olympic-games.purge');
 Route::post('/olympic-games/{olympicGame}/comments', [\App\Http\Controllers\SocialController::class, 'comment'])->name('comments.store');
 Route::post('/friends/{user}', [\App\Http\Controllers\SocialController::class, 'add'])->name('friends.add');
 Route::delete('/friends/{user}', [\App\Http\Controllers\SocialController::class, 'remove'])->name('friends.remove');
 Route::get('/friends', [\App\Http\Controllers\SocialController::class, 'friends'])->name('friends.index');
 Route::get('/feed', [\App\Http\Controllers\SocialController::class, 'feed'])->name('feed.index');
 Route::resource('olympic-games', OlympicGameController::class);
});
require __DIR__.'/auth.php';
