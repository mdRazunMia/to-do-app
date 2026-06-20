<?php

namespace Tests\Feature;

use App\Models\Todo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoTest extends TestCase
{
    use RefreshDatabase;

    // --- Web Routes ---

    public function test_guest_is_redirected_to_login()
    {
        $this->get(route('todos.index'))->assertRedirect(route('login'));
        $this->get(route('todos.create'))->assertRedirect(route('login'));
        $this->get(route('todos.show', 1))->assertRedirect(route('login'));
        $this->get(route('todos.edit', 1))->assertRedirect(route('login'));
        $this->post(route('todos.store'), [])->assertRedirect(route('login'));
        $this->put(route('todos.update', 1), [])->assertRedirect(route('login'));
        $this->delete(route('todos.destroy', 1))->assertRedirect(route('login'));
    }

    public function test_user_can_list_own_todos()
    {
        $user = User::factory()->create();
        Todo::factory()->count(3)->for($user)->create();

        $response = $this->actingAs($user)->get(route('todos.index'));

        $response->assertOk();
        $response->assertViewHas('todos');
        $this->assertCount(3, $response['todos']);
    }

    public function test_user_sees_only_own_todos_in_index()
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        Todo::factory()->count(2)->for($user)->create();
        Todo::factory()->count(3)->for($other)->create();

        $response = $this->actingAs($user)->get(route('todos.index'));

        $this->assertCount(2, $response['todos']);
    }

    public function test_user_can_view_create_form()
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('todos.create'))->assertOk();
    }

    public function test_user_can_create_todo()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('todos.store'), [
            'title' => 'My new task',
            'description' => 'Task details',
        ]);

        $response->assertRedirect(route('todos.index'));
        $this->assertDatabaseHas('todos', [
            'title' => 'My new task',
            'description' => 'Task details',
            'completed' => false,
            'user_id' => $user->id,
        ]);
    }

    public function test_create_todo_requires_title()
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->post(route('todos.store'), [
            'description' => 'No title here',
        ]);
        $response->assertSessionHasErrors('title');
    }

    public function test_user_can_view_own_todo()
    {
        $user = User::factory()->create();
        $todo = Todo::factory()->for($user)->create();

        $response = $this->actingAs($user)->get(route('todos.show', $todo));

        $response->assertOk();
        $response->assertViewHas('todo', $todo);
    }

    public function test_user_cannot_view_others_todo()
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $todo = Todo::factory()->for($other)->create();

        $response = $this->actingAs($user)->get(route('todos.show', $todo));

        $response->assertForbidden();
    }

    public function test_user_can_view_edit_form()
    {
        $user = User::factory()->create();
        $todo = Todo::factory()->for($user)->create();

        $response = $this->actingAs($user)->get(route('todos.edit', $todo));

        $response->assertOk();
        $response->assertViewHas('todo', $todo);
    }

    public function test_user_cannot_edit_others_todo()
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $todo = Todo::factory()->for($other)->create();

        $this->actingAs($user)->get(route('todos.edit', $todo))->assertForbidden();
    }

    public function test_user_can_update_own_todo()
    {
        $user = User::factory()->create();
        $todo = Todo::factory()->for($user)->create(['title' => 'Old Title']);

        $response = $this->actingAs($user)->put(route('todos.update', $todo), [
            'title' => 'Updated Title',
            'description' => 'Updated description',
            'completed' => true,
        ]);

        $response->assertRedirect(route('todos.index'));
        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'title' => 'Updated Title',
            'description' => 'Updated description',
            'completed' => true,
        ]);
    }

    public function test_user_cannot_update_others_todo()
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $todo = Todo::factory()->for($other)->create();

        $this->actingAs($user)->put(route('todos.update', $todo), [
            'title' => 'Hacked',
        ])->assertForbidden();
    }

    public function test_user_can_delete_own_todo()
    {
        $user = User::factory()->create();
        $todo = Todo::factory()->for($user)->create();

        $response = $this->actingAs($user)->delete(route('todos.destroy', $todo));

        $response->assertRedirect(route('todos.index'));
        $this->assertModelMissing($todo);
    }

    public function test_user_cannot_delete_others_todo()
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $todo = Todo::factory()->for($other)->create();

        $this->actingAs($user)->delete(route('todos.destroy', $todo))->assertForbidden();
        $this->assertModelExists($todo);
    }

    // --- API Routes ---

    public function test_api_requires_authentication()
    {
        $this->getJson('/api/todos')->assertUnauthorized();
        $this->postJson('/api/todos', [])->assertUnauthorized();
        $this->getJson('/api/todos/1')->assertUnauthorized();
        $this->putJson('/api/todos/1', [])->assertUnauthorized();
        $this->deleteJson('/api/todos/1')->assertUnauthorized();
    }

    public function test_api_can_list_todos()
    {
        $user = User::factory()->create();
        Todo::factory()->count(3)->for($user)->create();

        $response = $this->actingAs($user)->getJson('/api/todos');

        $response->assertOk();
        $response->assertJsonCount(3, 'data');
    }

    public function test_api_lists_only_own_todos()
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        Todo::factory()->count(2)->for($user)->create();
        Todo::factory()->count(3)->for($other)->create();

        $response = $this->actingAs($user)->getJson('/api/todos');

        $response->assertJsonCount(2, 'data');
    }

    public function test_api_can_create_todo()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/todos', [
            'title' => 'API Task',
            'description' => 'From API',
        ]);

        $response->assertCreated();
        $response->assertJsonPath('data.title', 'API Task');
        $this->assertDatabaseHas('todos', [
            'title' => 'API Task',
            'user_id' => $user->id,
        ]);
    }

    public function test_api_create_validates_title()
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->postJson('/api/todos', [
            'description' => 'No title',
        ]);
        $response->assertUnprocessable();
        $response->assertJsonValidationErrors('title');
    }

    public function test_api_can_show_todo()
    {
        $user = User::factory()->create();
        $todo = Todo::factory()->for($user)->create();

        $response = $this->actingAs($user)->getJson("/api/todos/{$todo->id}");

        $response->assertOk();
        $response->assertJsonPath('data.id', $todo->id);
    }

    public function test_api_cannot_show_others_todo()
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $todo = Todo::factory()->for($other)->create();

        $this->actingAs($user)->getJson("/api/todos/{$todo->id}")->assertForbidden();
    }

    public function test_api_can_update_todo()
    {
        $user = User::factory()->create();
        $todo = Todo::factory()->for($user)->create(['title' => 'Old']);

        $response = $this->actingAs($user)->putJson("/api/todos/{$todo->id}", [
            'title' => 'Updated',
            'completed' => true,
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'title' => 'Updated',
            'completed' => true,
        ]);
    }

    public function test_api_cannot_update_others_todo()
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $todo = Todo::factory()->for($other)->create();

        $this->actingAs($user)->putJson("/api/todos/{$todo->id}", [
            'title' => 'Hacked',
        ])->assertForbidden();
    }

    public function test_api_can_delete_todo()
    {
        $user = User::factory()->create();
        $todo = Todo::factory()->for($user)->create();

        $response = $this->actingAs($user)->deleteJson("/api/todos/{$todo->id}");

        $response->assertOk();
        $this->assertModelMissing($todo);
    }

    public function test_api_cannot_delete_others_todo()
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $todo = Todo::factory()->for($other)->create();

        $this->actingAs($user)->deleteJson("/api/todos/{$todo->id}")->assertForbidden();
        $this->assertModelExists($todo);
    }

    public function test_api_ping()
    {
        $this->getJson('/api/ping')->assertOk();
    }
}
