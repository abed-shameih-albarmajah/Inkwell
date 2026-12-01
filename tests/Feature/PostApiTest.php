<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_posts_can_be_managed_through_json_requests(): void
    {
        $data = ['title' => 'Postman example', 'description' => 'First draft'];
        $id = $this->postJson('/api/posts', $data)
            ->assertCreated()
            ->assertJsonPath('title', $data['title'])
            ->json('id');

        $this->postJson('/api/posts', $data)->assertUnprocessable()->assertJsonValidationErrors('title');
        $this->getJson('/api/posts?search=Postman')->assertOk()->assertJsonPath('data.0.id', $id);
        $this->getJson("/api/posts/$id")->assertOk()->assertJsonPath('id', $id);

        $data['description'] = 'Updated draft';
        $this->putJson("/api/posts/$id", $data)->assertOk()->assertJsonPath('description', 'Updated draft');
        $this->deleteJson("/api/posts/$id")->assertNoContent();
        $this->getJson("/api/posts/$id")->assertNotFound();
    }
}
