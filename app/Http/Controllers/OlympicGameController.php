<?php

namespace App\Http\Controllers;

use App\Models\OlympicGame;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class OlympicGameController extends Controller
{
    public function index()
    {
        return view('olympic-games.index', [
            'games' => auth()->user()->olympicGames()->orderBy('year')->get(),
            'owner' => auth()->user(),
        ]);
    }

    public function users()
    { return view('olympic-games.users', ['users' => User::orderBy('name')->get()]); }

    public function byUser(User $user)
    {
        $query = $user->olympicGames();
        if (auth()->user()->is_admin) $query->withTrashed();
        return view('olympic-games.index', ['games'=>$query->orderBy('year')->get(), 'owner'=>$user]);
    }

    public function restore(int $id)
    {
        $game = OlympicGame::onlyTrashed()->findOrFail($id);
        Gate::authorize('restore-game', $game);
        $game->restore();
        return back()->with('success', 'Олимпиада восстановлена');
    }

    public function purge(int $id)
    {
        $game = OlympicGame::onlyTrashed()->findOrFail($id);
        Gate::authorize('purge-game', $game);
        $path = $game->image_path;
        $game->forceDelete();
        if ($path) Storage::disk('public')->delete($path);
        return back()->with('success', 'Олимпиада удалена окончательно');
    }

    public function create()
    {
        Gate::authorize('create-game');
        return view('olympic-games.create', ['game' => new OlympicGame]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create-game');
        $game = OlympicGame::create($this->validated($request));

        return redirect()->route('olympic-games.show', $game)
            ->with('success', 'Олимпиада добавлена');
    }

    public function show(OlympicGame $olympicGame)
    {
        return view('olympic-games.show', ['game' => $olympicGame,
            'comments' => $olympicGame->comments()->with('user')->oldest()->orderBy('id')->get(),
            'friendIds' => auth()->user()->friends()->pluck('users.id')->all(),
        ]);
    }

    public function edit(OlympicGame $olympicGame)
    {
        Gate::authorize('manage-game', $olympicGame);
        return view('olympic-games.edit', ['game' => $olympicGame]);
    }

    public function update(Request $request, OlympicGame $olympicGame)
    {
        Gate::authorize('manage-game', $olympicGame);
        $data = $this->validated($request);

        // загрузили новую картинку — удаляем старый файл
        if (isset($data['image_path']) && $olympicGame->image_path) {
            Storage::disk('public')->delete($olympicGame->image_path);
        }

        $olympicGame->update($data);

        return redirect()->route('olympic-games.show', $olympicGame)
            ->with('success', 'Изменения сохранены');
    }

    public function destroy(OlympicGame $olympicGame)
    {
        Gate::authorize('manage-game', $olympicGame);
        $olympicGame->delete(); // Soft Delete: запись остаётся в БД (deleted_at)

        return redirect()->route('users.games', $olympicGame->user->username)
            ->with('success', 'Олимпиада удалена');
    }

    // ---------------- вспомогательные методы ----------------

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'city'            => ['required', 'string', 'max:100'],
            'year'            => ['required', 'integer', 'between:1896,2100'],
            'card_type'       => ['required', 'string', 'max:100'],
            'card_text'       => ['required', 'string', 'max:255'],
            'full_title'      => ['required', 'string', 'max:150'],
            'start_date'      => ['required', 'date'],
            'end_date'        => ['required', 'date', 'after_or_equal:start_date'],
            'stadium'         => ['required', 'string', 'max:150'],
            'countries_count' => ['required', 'integer', 'min:1'],
            'athletes_count'  => ['required', 'integer', 'min:1'],
            'sports'          => ['required', 'string', 'max:100'],
            'medal_winner'    => ['required', 'string', 'max:100'],
            'header_theme'    => ['required', 'in:athens,beijing,london,rio,tokyo'],
            'facts'           => ['nullable', 'string'],
            'image'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        // один факт = одна строка textarea
        $data['facts'] = array_values(array_filter(
            array_map('trim', explode("\n", $data['facts'] ?? ''))
        ));

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request->file('image'));
        }
        unset($data['image']);

        return $data;
    }

    // Меняем размер под верстку (карточка 300x250 → с запасом 600x500)
    private function storeImage(UploadedFile $file): string
    {
        $path = 'olympic-games/' . Str::uuid() . '.jpg';
        $image = Image::read($file)->cover(600, 500);
        Storage::disk('public')->put($path, (string) $image->toJpeg(85));

        return $path;
    }
}
