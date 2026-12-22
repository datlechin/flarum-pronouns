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

use Flarum\Testing\integration\TestCase;
use Flarum\User\User;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ShowPronounsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-pronouns');

        $this->prepareDatabase([
            User::class => [
                ['id' => 2, 'username' => 'normal', 'email' => 'normal@machine.local', 'is_email_confirmed' => 1, 'pronouns' => 'she/her'],
                ['id' => 3, 'username' => 'other', 'email' => 'other@machine.local', 'is_email_confirmed' => 1],
            ],
        ]);
    }

    /**
     * @return array<string, array{?int}>
     */
    public static function viewers(): array
    {
        return [
            'guest' => [null],
            'the user' => [2],
            'another user' => [3],
        ];
    }

    #[Test]
    #[DataProvider('viewers')]
    public function pronouns_are_visible_to_everyone(?int $actorId): void
    {
        $response = $this->send($this->request('GET', '/api/users/2', ['authenticatedAs' => $actorId]));

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('she/her', json_decode((string) $response->getBody(), true)['data']['attributes']['pronouns']);
    }

    #[Test]
    public function user_without_pronouns_has_null(): void
    {
        $response = $this->send($this->request('GET', '/api/users/3'));

        $this->assertNull(json_decode((string) $response->getBody(), true)['data']['attributes']['pronouns']);
    }

    #[Test]
    public function settings_are_sent_to_the_forum(): void
    {
        $response = $this->send($this->request('POST', '/api/settings', [
            'authenticatedAs' => 1,
            'json' => [
                'datlechin-pronouns.pronouns_prefix' => 'Pronouns:',
                'datlechin-pronouns.icon' => true,
            ],
        ]));

        $this->assertSame(204, $response->getStatusCode(), (string) $response->getBody());

        $response = $this->send($this->request('GET', '/api'));
        $attributes = json_decode((string) $response->getBody(), true)['data']['attributes'];

        $this->assertSame('Pronouns:', $attributes['pronounsPrefix']);
        $this->assertTrue($attributes['pronounsIcon']);
    }

    #[Test]
    public function settings_default_to_no_prefix_and_no_icon(): void
    {
        $response = $this->send($this->request('GET', '/api'));
        $attributes = json_decode((string) $response->getBody(), true)['data']['attributes'];

        $this->assertNull($attributes['pronounsPrefix']);
        $this->assertFalse($attributes['pronounsIcon']);
    }
}
