<?php
namespace Tests\Feature;
use App\Models\User;
use App\Models\OlympicGame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
class Lab4AccessTest extends TestCase {
 use RefreshDatabase;
 public function test_permissions_and_soft_deletes(): void {
  $owner=User::factory()->create(['username'=>'owner']);
  $other=User::factory()->create(['username'=>'other']);
  $admin=User::factory()->create(['username'=>'admin','is_admin'=>true]);
  $data=['city'=>'Paris','year'=>2024,'card_type'=>'Summer','card_text'=>'Test','full_title'=>'Paris','start_date'=>'2024-07-26','end_date'=>'2024-08-11','stadium'=>'Stadium','countries_count'=>200,'athletes_count'=>10000,'sports'=>'32','medal_winner'=>'USA','header_theme'=>'athens'];
  $this->get('/olympic-games')->assertRedirect('/login');
  $this->actingAs($owner)->post('/olympic-games',$data)->assertRedirect();
  $game=OlympicGame::firstOrFail(); $this->assertEquals($owner->id,$game->user_id);
  $this->actingAs($other)->get('/users/owner/games')->assertOk();
  $this->get('/olympic-games/'.$game->id.'/edit')->assertForbidden();
  $this->delete('/olympic-games/'.$game->id)->assertForbidden();
  $this->actingAs($owner)->delete('/olympic-games/'.$game->id)->assertRedirect();
  $this->assertSoftDeleted($game);
  $this->patch('/olympic-games/'.$game->id.'/restore')->assertForbidden();
  $this->actingAs($admin)->patch('/olympic-games/'.$game->id.'/restore')->assertRedirect();
  $this->assertNotSoftDeleted($game);
  $this->delete('/olympic-games/'.$game->id)->assertRedirect();
  $this->delete('/olympic-games/'.$game->id.'/purge')->assertRedirect();
  $this->assertDatabaseMissing('olympic_games',['id'=>$game->id]);
 }
}
