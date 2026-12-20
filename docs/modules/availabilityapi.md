# Availability API

`classic-lotgd/availabilityapi.php` · **Category:** Administrative · **Version:** 1.0.0 · **Author:** Shinobi Legends
**Requires:** mountrarity 1.2 (Mount Rarity), ninjamerchantstore 1.0 (Ninja Merchant Village Shop)
**Source:** NB-Core/modules (general)

## Summary
A read-only JSON API that tells outside tools (for example Discord bots) which mounts and Ninja Merchant items are available today. Each player can create a personal API token in their preferences. It is written for the NB-Core 2.x core (Doctrine DBAL) and will not run on a DragonPrime 1.1.x core.

## Resurrection compatibility
**Not planned for conversion.** It was written for another core and needs Ninja Merchant items.

## What it does
- **Preferences:** logged-in players get "Manage API token" under "Availability API" on the preferences page. The page explains the API, lists the endpoint URLs and shows curl examples, and offers Generate, Rotate and Revoke buttons (POST forms with a session-bound CSRF token).
  - Generate/Rotate create a random 256-bit URL-safe token, show it once, and store only its SHA-256 hash in the player's hidden `api_token_hash` pref. Revoke clears it.
- **Endpoints** (GET only, anonymous access allowed, token required in a header):
  - `runmodule.php?module=availabilityapi&endpoint=mounts`: active mounts that Mount Rarity marks as available today with days remaining > 0 (id, name, gold, gems, location, days remaining), sorted by name.
  - `runmodule.php?module=availabilityapi&endpoint=merchant`: buyable items not in the Ninja Merchant's `forbidden` list (id, name, category, description, gold, gems, charges, unique-for-player, and a `special_offer` flag for non-"Loot" items), sorted by category and name.
  - Token is sent as `X-API-TOKEN: <token>` or `Authorization: Bearer <token>` (if both are sent they must match). Never accepted in the URL.
  - Responses: 200 with `api_version`, `generated_at`, `data`, `meta.count`; 401 for a missing/bad token; 403 if the token owner's account is locked; 404, 405, 503 (data source unavailable) or 500 as JSON errors. Color codes and HTML are stripped from names and descriptions.
- Reading the API does not reroll availability or run any game logic.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| api_token_hash | API token hash (hidden, managed by the module) | (empty) |

## Hooks
- `footer-prefs`: adds the token management link.

## Database & files
- No tables. Reads `module_userprefs` (token lookup joined to `accounts`), `mounts`, `item`, and the module objprefs/settings of mountrarity and ninjamerchantstore.
- Helper files: `modules/availabilityapi/Authentication.php` (header parsing, token hashing and lookup), `modules/availabilityapi/Providers.php` (the two datasets).
- Uses `Lotgd\MySQL\Database` / Doctrine DBAL with bound parameters, and `color_sanitize()`.

## Notes
- Needs the NB-Core 2.x core (`Lotgd\MySQL\Database::getDoctrineConnection()`, PHP 7.4+ typed code with `declare(strict_types=1)`).
- The repo's `mountrarity.php` is version 1.1, so the required 1.2 is not met, and it has no `mountdays_remaining` objpref; with it every mount would be filtered out.
- Sets `allowanonymous`; the endpoints authenticate by header token and the token page refuses anonymous visitors, so this is safe as written. There is no rate limiting; the code expects the web server to do it.
- Any player (not only staff) can create a token, and it exposes only data players can already see in game.
