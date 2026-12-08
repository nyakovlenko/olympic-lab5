<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Friendship extends Model {
    protected $table = 'friends_users';
    protected $fillable = ['user_id', 'friend_id'];
    protected static function booted(): void {
        static::created(function (self $link) {
            // Без повторного события: обратная связь создаётся ровно один раз.
            self::withoutEvents(fn () => self::firstOrCreate([
                'user_id' => $link->friend_id, 'friend_id' => $link->user_id,
            ]));
        });
        static::deleted(function (self $link) {
            self::where('user_id', $link->friend_id)->where('friend_id', $link->user_id)->delete();
        });
    }
}
