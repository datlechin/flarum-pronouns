<?php

/*
 * This file is part of datlechin/flarum-pronouns.
 *
 * Copyright (c) 2021 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\Pronouns\Tests\integration;

use Flarum\Extend;
use Flarum\Group\Group;
use Flarum\Testing\integration\RetrievesAuthorizedUsers;
use Flarum\Testing\integration\TestCase;
use Flarum\User\User;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\ResponseInterface;

class EditPronounsTest extends TestCase
{
    use RetrievesAuthorizedUsers;

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-pronouns');
        $this->extend((new Extend\Csrf())->exemptRoute('register')->exemptRoute('users.update'));

        $this->prepareDatabase([
            User::class => [
                $this->normalUser(),
                ['id' => 3, 'username' => 'moderator', 'email' => 'moderator@machine.local', 'is_email_confirmed' => 1],
                ['id' => 4, 'username' => 'other', 'email' => 'other@machine.local', 'is_email_confirmed' => 1, 'pronouns' => 'she/her'],
            ],
            'group_user' => [
                ['user_id' => 3, 'group_id' => Group::MODERATOR_ID],
            ],
            'group_permission' => [
                ['permission' => 'user.edit', 'group_id' => Group::MODERATOR_ID],
            ],
        ]);
    }

    #[Test]
    public function user_can_set_own_pronouns(): void
    {
        $response = $this->patch(2, 2, 'they/them');

        $this->assertSame(200, $response->getStatusCode(), (string) $response->getBody());
        $this->assertSame('they/them', $this->json($response)['data']['attributes']['pronouns']);
        $this->assertSame('they/them', $this->stored(2));
    }

    #[Test]
    public function pronouns_are_trimmed(): void
    {
        $this->patch(2, 2, '  he/him  ');

        $this->assertSame('he/him', $this->stored(2));
    }

    /**
     * @return array<string, array{?string}>
     */
    public static function emptyValues(): array
    {
        return [
            'null' => [null],
            'empty string' => [''],
            'spaces' => ['   '],
        ];
    }

    #[Test]
    #[DataProvider('emptyValues')]
    public function an_empty_value_removes_the_pronouns(?string $value): void
    {
        $response = $this->patch(4, 4, $value);

        $this->assertSame(200, $response->getStatusCode(), (string) $response->getBody());
        $this->assertNull($this->stored(4));
    }

    #[Test]
    public function pronouns_longer_than_20_characters_are_rejected(): void
    {
        $response = $this->patch(2, 2, str_repeat('a', 21));

        $this->assertSame(422, $response->getStatusCode());
        $this->assertNull($this->stored(2));
    }

    #[Test]
    public function pronouns_of_20_multibyte_characters_are_accepted(): void
    {
        $response = $this->patch(2, 2, str_repeat('é', 20));

        $this->assertSame(200, $response->getStatusCode(), (string) $response->getBody());
        $this->assertSame(str_repeat('é', 20), $this->stored(2));
    }

    #[Test]
    public function user_cannot_set_another_users_pronouns(): void
    {
        $response = $this->patch(2, 4, 'he/him');

        $this->assertSame(403, $response->getStatusCode());
        $this->assertSame('she/her', $this->stored(4));
    }

    #[Test]
    public function user_with_the_edit_users_permission_can_set_another_users_pronouns(): void
    {
        $response = $this->patch(3, 4, 'they/them');

        $this->assertSame(200, $response->getStatusCode(), (string) $response->getBody());
        $this->assertSame('they/them', $this->stored(4));
    }

    #[Test]
    public function guest_cannot_set_pronouns(): void
    {
        $response = $this->patch(null, 4, 'he/him');

        $this->assertSame(401, $response->getStatusCode(), (string) $response->getBody());
        $this->assertSame('she/her', $this->stored(4));
    }

    #[Test]
    public function pronouns_cannot_be_set_on_sign_up(): void
    {
        $response = $this->send(
            $this->request('POST', '/register', [
                'json' => [
                    'username' => 'newuser',
                    'email' => 'newuser@machine.local',
                    'password' => 'too-obscure',
                    'pronouns' => 'he/him',
                ],
            ])
        );

        $this->assertSame(403, $response->getStatusCode(), (string) $response->getBody());
        $this->assertFalse(User::query()->where('username', 'newuser')->exists());
    }

    private function patch(?int $actorId, int $userId, ?string $pronouns): ResponseInterface
    {
        return $this->send(
            $this->request('PATCH', "/api/users/$userId", [
                'authenticatedAs' => $actorId,
                'json' => [
                    'data' => [
                        'type' => 'users',
                        'id' => (string) $userId,
                        'attributes' => ['pronouns' => $pronouns],
                    ],
                ],
            ])
        );
    }

    private function stored(int $userId): ?string
    {
        return $this->database()->table('users')->where('id', $userId)->value('pronouns');
    }

    /**
     * @return array<string, mixed>
     */
    private function json(ResponseInterface $response): array
    {
        return json_decode((string) $response->getBody(), true);
    }
}
