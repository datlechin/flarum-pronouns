# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.0.0] - 2026-12-22

### Added

- Users with the "Edit user attributes" permission can change a user's pronouns in the Edit User dialog.

### Changed

- **Breaking:** Requires Flarum 2.0.
- Pronouns are trimmed, and an empty value removes them.

### Fixed

- The prefix and the pronouns were shown without a space between them.

### Security

- Any user could change another user's pronouns through the API.

## [0.1.0] - 2021-12-26

Initial release.

[2.0.0]: https://github.com/datlechin/flarum-pronouns/compare/v0.1.0...v2.0.0
[0.1.0]: https://github.com/datlechin/flarum-pronouns/releases/tag/v0.1.0
