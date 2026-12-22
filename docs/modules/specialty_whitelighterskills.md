# Specialty - Whitelighter Skills

`classic-lotgd/specialty_whitelighterskills.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Justin (Diego) Holland - Built with Module Builder by Lonny Luberts
**Requires:** None (intended for the Whitelighter race)
**Source:** Specialties__specialty_whitelighterskills.zip from dragonprime-reborn.ca

## Summary
A specialty (code `WS`) themed on the Whitelighters from the TV show Charmed, with four combat skills. Unlocks at 10 dragon kills. Built with Lonny's Module Builder and fairly rough; the buffs are very strong.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, and I am not planning a conversion. Only `DA`, `MP` and `TS` from the bundled modules are accepted as specialties, which rules out the code `WS`. Players are never offered it (`specialty_onboarding.php:14,98,111`), the fight code refuses its abilities (`specialty_combat.php:21-24`), and anyone who did end up with it would fail the new-day check (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered on the new-day specialty screen to players with at least `mindk` dragon kills and no specialty. Only a nav link is shown; the description text is printed without a link.
- When chosen, `cost` donation points are added to `donationspent` (default 0, so free).
- **Fight skills** (cost in use points):
  - Orb (1) – 2 rounds, attack and defence x2, damage shield 2.
  - Healin Touch (2) – 3 rounds, attack and defence x3.
  - White Orb (3) – 4 rounds, attack and defence x4.
  - Blue Lighting (5) – 5 rounds, attack and defence x5.
  Each also sets `maxbadguydamage` (level/2 + 2..5), which does nothing without `minioncount`. Using a skill with too few points gives a 1-round "skill failed" buff.
- **Skill growth:** standard – each specialty increment gives +1 skill; every 3rd level gives an extra use point.
- **New day:** uses = skill/3, +1 if this is the player's specialty (always +1, even though the message reports the server's `specialtybonus` value).
- **Dragon kill:** skill and uses reset to 0.
- **Castle library (lonnycastle):** intended to let the player read a book for 3 turns to gain a skill level and a use (see Notes).

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | How many DKs do you need before the specialty is available? | 10 |
| cost | How many points do you need before the specialty is available? | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Whitelighter Skills | 0 |
| uses | Uses of Whitelighter Skills allowed | 0 |

## Hooks
- `apply-specialties` – applies the chosen skill buff and deducts uses.
- `castlelib` – handles the library book read (checks `op69=tactics`).
- `castlelibbook` – adds the book to the library list.
- `choose-specialty` – offers the specialty on the new-day screen.
- `dragonkill` – resets skill and uses.
- `fightnav-specialties` – skill links in the fight nav.
- `incrementspecialty` – skill level gain.
- `newday` – recalculates uses.
- `pointsdesc` – lodge points description when `cost` > 0.
- `set-specialty` – intro text, charges `cost`.
- `specialtycolor`, `specialtymodules`, `specialtynames` – registers code `WS`, colour `` `7 ``, name.

## Database & files
No tables. Uninstall clears `specialty` for all accounts with `WS`.

## Notes
- The library book is broken: `castlelibbook` adds an empty-label nav (invisible) and prints only ". (3 Turns)", while `castlelib` reacts to `op69=tactics`. That value is used by other library-book specialties (e.g. specialtytacticsskills, specialtydragoon), so reading their book also gives this module +1 skill/use and costs 3 extra turns, even for non-Whitelighters.
- `pointsdesc` calls `output($format, $str)` even when `cost` is 0, with `$format`/`$str` undefined.
- `specialtynames` shows the name when `cost` <= available points, so with cost 0 it is always listed; `cost` is only charged, never checked, when choosing.
- Buff multipliers of x2 to x5 on both attack and defence are far above standard specialties.
- No race check despite the description saying it is for the Whitelighter race.
- Many typos in player text ("Healin Touch", "{baguy}", an unclosed `{badguy` placeholder in White Orb).
