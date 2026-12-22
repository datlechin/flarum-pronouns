<?php

/*
 * This file is part of datlechin/flarum-pronouns.
 *
 * Copyright (c) 2021 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\Pronouns;

use Datlechin\Pronouns\Api\UserResourceFields;
use Flarum\Api\Resource\UserResource;
use Flarum\Extend;

return [
    (new Extend\Frontend('forum'))
        ->js(__DIR__.'/js/dist/forum.js'),

    (new Extend\Frontend('admin'))
        ->js(__DIR__.'/js/dist/admin.js'),

    new Extend\Locales(__DIR__.'/locale'),

    (new Extend\ApiResource(UserResource::class))
        ->fields(UserResourceFields::class),

    (new Extend\Settings())
        ->serializeToForum('pronounsPrefix', 'datlechin-pronouns.pronouns_prefix')
        ->serializeToForum('pronounsIcon', 'datlechin-pronouns.icon', 'boolval'),
];
