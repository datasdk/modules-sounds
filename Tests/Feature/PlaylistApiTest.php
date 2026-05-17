<?php

namespace Modules\Sounds\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Sounds\Models\Playlists;
use App\Models\User;
use Tests\TestCase;

class PlaylistApiTest extends TestCase
{
    
    use RefreshDatabase;

    protected $user;


    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }


    public function test_it_can_list_playlists()
    {

        Playlists::factory()->count(3)->create();

        $response = $this->actingAs($this->user)->getJson(route('api.sounds.playlists.index'));

        $response->assertStatus(200);

    }


    public function test_it_can_show_a_playlist()
    {

        $playlist = Playlists::factory()->create();

        $response = $this->actingAs($this->user)->getJson(route('api.sounds.playlists.show', $playlist->id));

        $response->assertStatus(200)
                 ->assertJsonFragment(['id' => $playlist->id]);

    }


    public function test_it_can_soft_delete_a_playlist()
    {
        $playlist = Playlists::factory()->create();

        $response = $this->actingAs($this->user)->deleteJson(route('api.sounds.playlists.destroy', $playlist->id));

        $response->assertNoContent(); // Eller 204, hvis du bruger No Content

        // Sikrer at playlisten ikke findes i "normale" queries (soft deleted)
        $this->assertDatabaseMissing('categories', ['id' => $playlist->id]);

        // Alternativt kan du tjekke det manuelt:
        // $this->assertNull(Playlists::find($playlist->id));
        // $this->assertNotNull(Playlists::withTrashed()->find($playlist->id));
    }


}
