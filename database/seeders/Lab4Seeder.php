<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
class Lab4Seeder extends Seeder {
 public function run(): void {
  $a=User::firstOrCreate(['email'=>'anna@example.test'],['name'=>'Анна','username'=>'anna','password'=>'DemoLab4!2026']);
  $b=User::firstOrCreate(['email'=>'ivan@example.test'],['name'=>'Иван','username'=>'ivan','password'=>'DemoLab4!2026']);
  $admin=User::firstOrCreate(['email'=>'admin@example.test'],['name'=>'Администратор','username'=>'admin','password'=>'DemoLab4!2026']);
  foreach(DB::table('olympic_games')->whereNull('user_id')->orderBy('id')->get() as $i=>$game) DB::table('olympic_games')->where('id',$game->id)->update(['user_id'=>$i%2?$b->id:$a->id]);
 }
}
