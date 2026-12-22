<?php

/*
 * This file is part of datlechin/flarum-pronouns.
 *
 * Copyright (c) 2021 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\Pronouns\Api;

use Flarum\Api\Context;
use Flarum\Api\Schema;
use Flarum\User\User;

class UserResourceFields
{
    /**
     * @return array<Schema\Str>
     */
    public function __invoke(): array
    {
        return [
            Schema\Str::make('pronouns')
                ->nullable()
                ->maxLength(20)
                ->writable(function (User $user, Context $context) {
                    $actor = $context->getActor();

                    return $context->updating() && ($actor->id === $user->id || $actor->can('edit', $user));
                })
                ->deserialize(function (mixed $value) {
                    if (! is_string($value)) {
                        return $value;
                    }

                    $value = trim($value);

                    return $value === '' ? null : $value;
                }),
        ];
    }
}
