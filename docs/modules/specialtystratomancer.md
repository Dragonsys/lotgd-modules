# Specialty - Stratomancer

`classic-lotgd/specialtystratomancer.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Lightbringer, with modifications by CortalUX
**Requires:** None (village weather button needs the `weather` module)
**Source:** Specialties__specialtystratomancer.zip from dragonprime-reborn.ca

## Summary
A weather-magic specialty (code `ST`, "Weather Control") with four combat skills, plus a button in the village (and Shades) that lets the player spend a use point to change the `weather` module's current weather.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Resurrection recognises only three specialties from the bundled modules, `DA`, `MP` and `TS`, so a new one with the code `ST` has nowhere to go. It is never offered (`specialty_onboarding.php:14,98,111`), its abilities are refused in combat (`specialty_combat.php:21-24`), and a player holding it fails the check at new day (`newday_daily.php:96-97`).

## What it does
- **Choosing:** offered at new day if the player has `mindk` dragon kills and a lifetime donation total of at least `cost` (no points are spent).
- **Fight skills:**
  - Fogweaving (1) – enemy attack x0.5, 5 rounds.
  - Blizzard Summoning (2) – 5 minions hitting 15 to level x10, enemy defence x0.3, 8 rounds.
  - Wind Wall (3) – defence x5, attack x-5, enemy attack x0.75 and defence x1.5, 10 rounds.
  - Call Lightning (5) – 5 minions hitting attack x2 to x4, 5 rounds.
- **Weather control:** if the player is a Stratomancer with more than 1 use and `weather` is active, the village shows a "Change the weather..." image button (random of three images) or a text link (per the player's `check_img` pref); the Shades show one too. The page lists the weather module's eight weather types as radio buttons; submitting sets the current weather (world, micro-location or shades weather, depending on where the player is), costs 1 use and posts a news line.
- **Skill growth/new day:** standard – extra use every 3 levels; uses = skill/3 + 1.
- **Dragon kill:** skill and uses reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs needed before the specialty is available | 5 |
| cost | Donation points needed before the specialty is available | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| check_img | Show stratomancer summon images or text (0 image, 1 text) | 0 |
| skill | Skill points in Weather Control | 0 |
| uses | Uses of Weather Control allowed | 0 |

The pref is only shown in player preferences to Stratomancers (`checkuserpref`).

## Hooks
- `choose-specialty`, `set-specialty` – offer and intro story.
- `fightnav-specialties`, `apply-specialties` – skill links and buffs.
- `newday` – recalculates uses.
- `incrementspecialty` – skill gain.
- `specialtynames`, `specialtycolor` – code `ST`, colour `` `! ``.
- `specialtymodules` – registered, but the handler case is misspelled `specialtymodule` (and names a non-existent `specialtystratomancerskills`), so it never answers.
- `dragonkill` – resets skill/uses.
- `pointsdesc` – Lodge description.
- `village`, `shades` – weather-change button.
- `checkuserpref` – hides the image pref from non-Stratomancers.

## Database & files
- No tables. Reads and writes the `weather` module's settings (`weather`, `microwx`, `shadeswx`, `weather1`..`weather8`, `microloc`, `enablemicro`, `enableshades`).
- Button images are in `modules/specialtystratomancer/images/specialtystratomancer/` (button1–3.png); copy that folder to the game's `images/specialtystratomancer/`.
- Uninstall clears `ST`.

## Notes
- `op=changed` takes the weather number from POST and only checks it is numeric; an out-of-range number sets the weather to an empty string. It also never checks again that the player still has uses.
- Choosing checks total `donation`, not unspent points.
- Return link always goes to `village.php`, even from the Shades.
- `pointsdesc` outputs undefined variables when `cost` is 0. Install/uninstall print banners.
