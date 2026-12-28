# Changelog

All notable changes to `andreapollastri/checkin-client` are documented here.

## [Unreleased]

## [1.0.0] - 2026-12-28

First release on Packagist.

### Added

- OpenID Connect relying party: discovery, Authorization Code + PKCE (S256), state, nonce, RS256 ID token verification against JWKS (with key-rotation refresh), UserInfo.
- `UserResolver` (subject → verified e-mail → create) with `ResolvesUsers` contract, `user.sync` and `user.defaults`.
- Routes `auth/checkin/{redirect,callback,logout}` and RP-initiated logout.
- `<x-checkin-button />` Blade component and `Checkin\Filament\CheckinPlugin` for Filament 4/5 panels.
- Events `LoggedIn`, `UserCreated`, `UserLinked`, `LoginFailed`.
- Artisan `checkin:install` and `checkin:status`; `about` section.
- `CHECKIN_SCOPES` and `Identity::roles()`, to use the roles given on Checkin.
- Testbench suite, run on every supported PHP and Laravel version.

### Changed since the development version

If you installed the package from the Git repository before this release:

- **`CHECKIN_URL` is required.** It used to fall back to `https://iam.ap.it`. Without it the sign-in stays off and `checkin:status` says so.

### Fixed since the development version

- A user linked to one Checkin account could be taken over by another account that later received the same e-mail address. It is now refused with a message.
- The e-mail was compared case by case: `Ada@Example.com` in your table ended in a second user instead of a link.
- With Filament, a failed sign-in ended on the home page without a word, and a successful one there too instead of in the panel. The person now returns to the panel, or to its login page with the reason under the button.
- An e-mail that belongs to a user that cannot be linked, or a Checkin account that sends no e-mail, ended in a 500 error. Both now end on the login page with a message.

[Unreleased]: https://github.com/andreapollastri/checkin-client/compare/1.0.0...HEAD
[1.0.0]: https://github.com/andreapollastri/checkin-client/releases/tag/1.0.0
