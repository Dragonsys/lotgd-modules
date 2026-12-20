# Donator Skin

`classic-lotgd/donatorskin.php` · **Category:** Lodge · **Version:** 2008-08-05 · **Author:** Dan Hall
**Requires:** None
**Source:** donatorskin.zip from dragonprime-reborn.ca

## Summary
Restricts any display skin whose file name contains "donator" to players who have bought access in the Hunter's Lodge, either per game day or permanently. Intended for ad-free skins for supporters.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Sells access to "donator" skins; Resurrection has one template and no skin choice. Details: lib/template.php:35-36: skins and skin selection are gone (only templates/resurrection.htm exists; cookie and defaultskin are not read), so there is no skin to restrict or sell. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Lodge**: "Donator-Only Skins" nav (hidden once the player has permanent access). Options:
  - Permanent access for `buyingpoints` (1000) donation points; free for players whose lifetime donation points are at least `freebiepoints` (5000).
  - 1, 10 or 100 game days of access at 1 point per day.
- Each new day uses up one day of access and tells the player how many are left.
- On the village, forest and new-day pages, a player without access whose `template` cookie contains "donator" is told so and the cookie is cleared, returning them to the default skin.
- The Lodge points list describes the offer.
- Install step: rename or create skins so their template file name contains "donator" (e.g. `improbable-donator.htm`).

## Settings
| Setting | Description | Default |
|---|---|---|
| freebiepoints | Lifetime donation points (spent or unspent) after which donator skins are free forever | 5000 |
| buyingpoints | Cost of permanent access for players below that total | 1000 |
| permanentpurchased | How many players have bought permanent access (statistic) | 0 |
| dayspurchased | How many ad-free game days have been bought (statistic) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| haspermanent | Does this player have permanent access? | 0 |
| daysleft | How many game days of access are left | 0 |

## Hooks
- `lodge` – purchase nav.
- `pointsdesc` – description in the Lodge points list.
- `village`, `forest` – reset a donator skin cookie for players without access.
- `newday` – counts down days and resets the skin when they run out.

## Database & files
None. Works on the `template` cookie.

## Notes
- Enforcement only clears the browser cookie on three page types; the skin is cosmetic, so a player can keep using it on other pages or by setting the cookie again.
- The day-purchase pages check lifetime `donation` rather than points available; the navs are only offered when enough points are available, so this relies on nav flow.
- Permanent purchase needs strictly more available points than the price.
- `download` is set to the placeholder "fix_this".
