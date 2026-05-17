<?php

namespace Modules\Sounds\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Sounds\Models\Sounds;
use Modules\Sounds\Models\MediaSeen;
use App\Models\User;
use Tests\TestCase;
use Carbon\Carbon;

class SoundApiTest extends TestCase
{

    use RefreshDatabase;

    protected $user;


    protected function setUp(): void
    {

        parent::setUp();

        $this->user = User::factory()->create();

    }


    public function test_it_can_list_sounds()
    {

        Sounds::factory()->count(3)->create();

        $response = $this->actingAs($this->user)->getJson(route('api.sounds.sounds.index'));

        $response->assertStatus(200);
    }


    public function test_it_can_show_a_sound()
    {

        $sound = Sounds::factory()->create();

        $response = $this->actingAs($this->user)->getJson(route('api.sounds.sounds.show', $sound->id));

        $response->assertStatus(200);

    }


    public function test_it_can_create_a_sound()
    {

        $data = [
            'name' => 'New Sound',
            'type' => 'sound',
            'description' => 'This is a test sound',
            'url' => 'https://example.com/sound.mp3',
            'active' => true,
        ];

        $response = $this->actingAs($this->user)->postJson(route('api.sounds.sounds.store'), $data);

        $response->assertStatus(201);

    }


    public function test_it_can_update_a_sound()
    {

        $sound = Sounds::factory()->create();

        $data = [
            'name' => 'Updated Sound',
            'description' => 'Updated description',
            'url' => 'https://example.com/updated.mp3',
            'active' => true,
        ];


        $response = $this->actingAs($this->user)->putJson(route('api.sounds.sounds.update', $sound->id), $data);

        $response->assertStatus(200);

    }


    public function test_it_can_mark_sound_as_seen()
    {

        $sound = Sounds::factory()->create();

        $response = $this->actingAs($this->user)->postJson(route('api.sounds.seen', $sound->id), [
            'seen' => true,
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('media_seen', [
            'media_id' => $sound->id,
            'user_id' => $this->user->id,
        ]);
    }

}
