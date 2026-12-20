# Specialty - Nekomancer

`classic-lotgd/specialtynekomancer.php` · **Category:** Specialties · **Version:** 1.2 · **Author:** Iori, some aspects based on 'White Knight' by Admin Lexington
**Requires:** None (uses `alignment` and `speed` if active; built around a "Felyne" race)
**Source:** Specialties__specialtynekomancer1.zip from dragonprime-reborn.ca

## Summary
A cat-summoning specialty (code `NM`) with five skills, a "Class Proficiency" level that grows over time, and extra perks for Felyne-race players. Gated by dragon kills, donation points and (in practice) the alignment module.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Adds a new specialty (code NM); core accepts only DA/MP/TS from the bundled modules. Details: (S): code NM is never offered (specialty_onboarding.php:14,98,111), its abilities are refused (specialty_combat.php:21-24), and a player holding it fails newday_daily.php:96-97. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- **Choosing:** offered at new day if the player has at least `mindk` dragon kills, at least `cost` unspent donation points, and the alignment module is active and the player's alignment matches `alignenum` (ignore / at or below `alignlo` / at or above `alignhi` / between the two). Choosing it deducts `cost2` donation points (capped at the player's total). If the `speed` module is active it also sets a speed bonus of 12 + proficiency (24 + proficiency for Felyne).
- **Felyne bonus:** a player whose race is exactly `Felyne` gets: +1 effective use when checking which skills to show, cheaper skills (cost reduced by 1, minimum 1), `newdaycharm` charm each new day, a `incchance`% chance of 2 proficiency points per skill level, and stronger skill variants.
- **Fight skills** (use cost in brackets):
  - Rain of Kittens (1) – on 1.1.1+ with companions enabled, summons several "Cute Kitty" companions (count based on charm / DKs / level); otherwise a multi-minion damage buff lasting 4 + proficiency/5 rounds.
  - Keen Sight (3) – grants 1 extra forest turn; attack x1.0–1.2, defence x(1.5 + proficiency/20) for 3 + gems/100 rounds (max 15). Felyne also get a permanent x1.1 damage buff.
  - CoPyKaT (6) – a damage shield reflecting 100% of damage taken, 5 rounds (8 for Felyne).
  - Summon Tiger (10) – a Tiger companion (1.1.1+) or a mauling buff.
  - Nekomimi Mode (15) – attack/defence boost and halved enemy attack; Felyne get zero enemy attack and invulnerability when under 25% HP.
- **Skill growth:** every skill level gives +1 use immediately and +1 (or 2) proficiency points; every `nmlevelincrement` points raises the proficiency rating by 1. Proficiency is not reset on dragon kill.
- **New day:** uses = skill + 1 for Nekomancers; alignment is changed by `loss` (default -5) if the alignment module is active. Companions flagged `nonewday` are removed.
- **Dragon kill:** skill and uses reset to 0.

## Settings
| Setting | Description | Default |
|---|---|---|
| alignenum | Alignment rule: 0 Ignore, 1 Above High, 2 Below Low, 3 In between | 3 |
| alignlo | Low alignment threshold | -75 |
| alignhi | High alignment threshold | 50 |
| isfelyne | Does player have to be Felyne race to choose this specialty? | 0 |
| mindk | DKs needed before the specialty is available | 10 |
| cost | Donation points needed before the specialty is available | 10 |
| cost2 | Donation points deducted whenever someone chooses this specialty | 0 |
| loss | Alignment adjustment each new day for Nekomancers | -5 |
| nmlevelincrement | Successful level-ups per Class Proficiency point | 10 |
| incchance | Chance (%) for a Felyne to gain an extra level increment point | 20 |
| newdaycharm | Bonus charm every new day for Felyne | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Nekomancer | 0 |
| uses | Uses of Nekomancer allowed | 0 |
| nmlevelpoints | Current level points | 0 |
| nmlevel | Current Nekomancer proficiency level | 0 |

An undeclared pref `num` (kitty companion counter) is also used.

## Hooks
- `choose-specialty` – offers the specialty when DK/points/alignment rules pass.
- `set-specialty` – intro text, speed bonus, `cost2` deduction.
- `fightnav-specialties` / `apply-specialties` – skill links and effects.
- `newday` (registered twice) – Felyne charm, uses, alignment change, companion cleanup.
- `incrementspecialty` – skill and proficiency gain.
- `specialtynames`, `specialtycolor`, `specialtymodules` – code `NM`, colour `` `v ``.
- `dragonkill` – resets skill/uses.
- `pointsdesc` – Lodge description when `cost` > 0.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `NM`.

## Notes
- Without the alignment module active, `$allow` is never set, so the specialty is never offered, even with `alignenum` = Ignore.
- The `isfelyne` setting has no effect: the check is `$bonus > 1`, but `$bonus` is only ever 0 or 1.
- Felyne players see skill links one use point earlier (`uses + 1`), but the apply check is `uses >= l`, so clicking such a link does nothing.
- The new-day message mentions `specialtybonus` extra uses, but only +1 is actually given.
- Rain of Kittens divides by dragon kills and level; with `mindk` set to 0 a 0-DK player gets a division by zero.
- Speed bonus is added again every time the specialty is chosen.
