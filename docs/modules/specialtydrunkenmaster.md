# Specialty - Drunken Master

`classic-lotgd/specialtydrunkenmaster.php` · **Category:** AW-Specialties · **Version:** 1.21+jt · **Author:** Aelia, with Iori
**Requires:** drinks 1.1
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
A premium specialty bought with donation points in the Hunter's Lodge. Drunken Masters fuel combat skills with drunkenness from the `drinks` module, gain a "Class Proficiency" level over many level-ups, and unlock stronger skills and permanent buffs up to proficiency 56, after which the specialty is free to pick.

## What it does
- **Lodge**: once the player has `mindk` dragon kills (default 10) and proficiency is 56 or lower, "Drunken Master (`cost` points)" (default 100) sells a token. Each token allows choosing the specialty once.
- **Choosing**: on the specialty selection page the option appears if the player has a token or proficiency above 56. Choosing it uses up a token (unless above 56).
- **Proficiency**: each time the specialty would gain a level, a point is added; every `dmlevelincrement` points (default 14) proficiency rises by 1. With `uselogscale` on, the points needed are floor(ln(level + 2) × 5) instead, so early levels come faster. Level-ups announce newly learned skills and titles.
- **Titles and permanent buff** (reapplied each new day): Initiate (1), Novice (6, +3% attack/defence), Adept (18, +5%), Master (32, +8%), Grand Master (48, +10%), Guru (100, +25%).
- **Always drunk**: from proficiency 8 the player's drunkenness never drops below one third of `drinks`' maximum, from 20 two thirds, from 38 the full maximum (checked on new day and when sobering up). Sobering up is also halved for this specialty.
- **Drunk power** is drunkenness above the `drinks` maximum, capped at 200 + 10 × proficiency. Charstats replaces the `drinks` bars with a "% Drunk" bar.
- **Combat skills** (each costs drunk power and then has a cooldown in rounds; cooldown drops by 1 per round, or 5/10 for auto-fight, and resets after a win):
  - Drink (always): adds 30/60/120/180 drunk power by rank; 0.8× attack for one round; cooldown 3.
  - Alcohol Healing (always): regenerates 0.5/0.75/1/1.5 × level HP per round for 4–10 rounds; cost 35/65/95/135; cooldown 4.
  - Drunken Movement (from 2): defence ×1.12–1.5 for 4–10 rounds; cost 75–150; cooldown 6.
  - Drunken Boxing (from 4): attack ×1.12–1.5 for 4–10 rounds; cost 75–150; cooldown 6.
  - Breathe Fire (from 8): 1–4 flame hits per round up to level × 1–2 damage for 4–10 rounds; cost 50–200; cooldown 5.
  - Drunken Fury (from 28): attack and defence ×2/2.5/3 for 3–5 rounds; cost 300/400/500; cooldown 11.
  - The rank of each skill rises at set proficiency levels (e.g. Drink like a Demon at 16, a Devil at 32, the Gods at 56).
- Hall of fame: registers with the `classhof` module (and a `drunkenhof` variant) to list top proficiency.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | Dragon kills needed before the specialty is available | 10 |
| cost | Donation points per token (one selection) | 100 |
| dmlevelincrement | Successful level-ups per Class Proficiency point | 14 |
| uselogscale | Make abilities come quicker in the early levels | off |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| dmlevelpoints | Current level points toward the next proficiency level | 0 |
| dmlevel | Current Drunken Master proficiency | 0 |
| cooldown | Cooldown for skills (rounds) | 0 |
| buys | Tokens left (times the specialty can be chosen) | 0 |

## Hooks
- `choose-specialty`, `set-specialty`, `specialtynames`, `specialtycolor` – specialty registration and selection.
- `fightnav-specialties` (priority 49) – skill navs (greyed out during cooldown or without enough drunk power).
- `apply-specialties` – applies the chosen skill.
- `incrementspecialty` – proficiency points and level-ups.
- `newday` – permanent buff and minimum drunkenness.
- `soberup` (priority 49, `specialtydrunkenmaster_dohook2`) – halves sobering; `soberup` (normal) – re-applies minimum drunkenness.
- `battle` – counts down the cooldown; `battle-victory` – resets the cooldown.
- `charstats` (priority 51) – drunk power bar.
- `pointsdesc`, `lodge` – lodge description and token purchase.
- `classhof`, `classhofspec`, `drunkenhof`, `drunkenhofspec` – hall of fame integration.

## Database & files
No tables. Helper code is in `modules/drunkenmaster/`: `apply-specialties.php`, `charstats.php`, `cooldownnavs.php`, `nocooldownnavs.php`, `incrementspecialties.php`, `newday.php`, `soberup.php` (included into the hook function's scope). Reads and writes the `drinks` module's `drunkeness` pref and `maxdrunk` setting.

## Notes
- Needs `drinks` (and optionally `classhof`), both in this repo. Uninstall resets anyone with specialty `AW-DM` so they choose again.
- The charstats helper caps drunk power by setting `drunkeness` to `200 + 10 × level`, forgetting to add `maxdrunk`, so the cap lowers drunkenness much more than intended.
- The Major Alcohol Healing nav is enabled at 65 drunk power though it costs 95. The apply code itself does not check drunk power or cooldown; it counts on the menu only offering usable skills.
- `incrementspecialties.php` uses an undefined `$cccode` (typo) in the level-1 message, and the `set-specialty` hook calls `page_header()` again.
- The helper files are pulled in with `require_once`, so if a hook fires twice in one request the second call does nothing.
