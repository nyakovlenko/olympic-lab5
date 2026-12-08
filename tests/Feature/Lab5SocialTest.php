<?php
namespace Tests\Feature;
use App\Models\User;
use App\Models\OlympicGame;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class Lab5SocialTest extends TestCase {
    use RefreshDatabase;
    public function test_social_workflow(): void {
        $a = User::factory()->create(['username'=>'alice']);
        $b = User::factory()->create(['username'=>'bob']);
        $c = User::factory()->create(['username'=>'carol']);
        $data=['city'=>'Paris','year'=>2024,'card_type'=>'Summer','card_text'=>'Test','full_title'=>'Paris','start_date'=>'2024-07-26','end_date'=>'2024-08-11','stadium'=>'Stadium','countries_count'=>200,'athletes_count'=>10000,'sports'=>'32','medal_winner'=>'USA','header_theme'=>'athens'];
        $this->actingAs($b)->post('/olympic-games',$data)->assertRedirect();
        $game=OlympicGame::firstOrFail();
        $this->post('/olympic-games/'.$game->id.'/comments',['body'=>'Own comment'])->assertRedirect();
        $this->actingAs($a)->post('/olympic-games/'.$game->id.'/comments',['body'=>'Other comment','user_id'=>$c->id])->assertRedirect();
        $this->assertDatabaseHas('comments',['body'=>'Other comment','user_id'=>$a->id,'olympic_game_id'=>$game->id]);
        $this->post('/friends/'.$b->id)->assertRedirect();
        $this->post('/friends/'.$b->id)->assertRedirect();
        $this->assertDatabaseCount('friends_users',2);
        $this->assertDatabaseHas('friends_users',['user_id'=>$b->id,'friend_id'=>$a->id]);
        $this->post('/friends/'.$a->id)->assertStatus(422);
        $this->get('/feed')->assertOk()->assertSee('Paris');
        $this->get('/olympic-games/'.$game->id)->assertOk()->assertSee('★ Друг')->assertSee('Own comment');
        $this->actingAs($c)->get('/feed')->assertOk()->assertDontSee('Paris');
        $this->actingAs($a)->delete('/friends/'.$b->id)->assertRedirect();
        $this->assertDatabaseCount('friends_users',0);
        $this->get('/feed')->assertOk()->assertDontSee('Paris');
        $this->get('/olympic-games/'.$game->id)->assertOk()->assertDontSee('★ Друг');
    }
}
