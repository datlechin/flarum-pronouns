# Personal Pronouns

[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE.md) [![Latest Stable Version](https://img.shields.io/packagist/v/datlechin/flarum-pronouns.svg)](https://packagist.org/packages/datlechin/flarum-pronouns) [![Total Downloads](https://img.shields.io/packagist/dt/datlechin/flarum-pronouns.svg)](https://packagist.org/packages/datlechin/flarum-pronouns) [![Sponsor](https://img.shields.io/github/sponsors/datlechin?logo=githubsponsors&label=Sponsor)](https://github.com/sponsors/datlechin)

A [Flarum](https://flarum.org) extension. Add pronouns to user profiles and user cards. Based on [shriker/flarum-pronouns](https://github.com/shriker/flarum-pronouns).

![User card](screenshots/user-card.png)

## Features

- Users set their pronouns in their account settings, up to 20 characters.
- Pronouns are shown on the user card and the profile page.
- Users with the "Edit user attributes" permission can change a user's pronouns in the Edit User dialog.

![Change Pronouns dialog](screenshots/modal.png)

## Installation

Requires Flarum 2.0.

```sh
composer require datlechin/flarum-pronouns:"*"
```

## Updating

```sh
composer update datlechin/flarum-pronouns:"*"
php flarum migrate
php flarum cache:clear
```

## Settings

| Setting | Default | Description |
| --- | --- | --- |
| Pronouns prefix | Empty | Text shown before the pronouns. |
| Pronouns icon | Off | Shows an icon instead of the prefix. |

## Sponsors

If this extension is useful to you, you can sponsor the work via [GitHub Sponsors](https://github.com/sponsors/datlechin) or [Buy Me a Coffee](https://buymeacoffee.com/ngoquocdat).

## Links

- [Packagist](https://packagist.org/packages/datlechin/flarum-pronouns)
- [GitHub](https://github.com/datlechin/flarum-pronouns)
- [Discuss](https://discuss.flarum.org/d/29740)
