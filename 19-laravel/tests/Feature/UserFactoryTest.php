<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class UserFactoryTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_generated_users_receive_unique_emails_and_documents_when_profile_emails_repeat_in_a_batch(): void
    {
        Http::fake([
            'https://random-profiles.com/v1/profiles*' => Http::response([
                'profiles' => [
                    [
                        'name' => [
                            'first' => 'Marion',
                            'last' => 'Robert',
                        ],
                        'email' => 'marion.robert72@icloud.com',
                    ],
                ],
            ]),
        ]);
        Http::preventStrayRequests();

        $users = User::factory(2)->create();

        $this->assertNotSame($users[0]->email, $users[1]->email);
        $this->assertNotSame($users[0]->document, $users[1]->document);
        $this->assertDatabaseCount('users', 2);
    }

    public function test_generated_users_replace_names_containing_han_characters(): void
    {
        Http::fake([
            'https://random-profiles.com/v1/profiles*' => Http::response([
                'profiles' => [
                    [
                        'name' => [
                            'first' => '小明',
                            'last' => '王',
                        ],
                        'email' => 'profile@example.com',
                    ],
                ],
            ]),
        ]);
        Http::preventStrayRequests();

        $user = User::factory()->create();

        $this->assertSame(0, preg_match('/\p{Han}/u', $user->fullname));
        $this->assertModelExists($user);
    }
}
