# Onslaught

`improbable-island/modules/onslaught.php` · **Category:** Improbable · **Version:** 2012-03-17 · **Author:** Dan Hall, modified by Cousjava
**Requires:** None declared; in practice cityprefs, staminasystem and worldmapen (Improbable Island versions)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Improbable Island's outpost-siege system. Monsters build up outside every town over time; players lower the count by winning fights and can spend stamina reinforcing the town walls. If the monsters outnumber the wall hitpoints, the town is "breached" and players entering it are thrown straight into fights. It is tightly bound to Improbable Island's stamina system, city prefs and world map, and will not run on stock core without those.

## What it does
**Monster build-up.** Whenever any player loads a village page and at least `spawnevery` seconds (default 600) have passed since the last spawn, every city in the `cityprefs` table gains `ceil(cityrate/100 × spawnrate/100 × players/difficulty)` creatures, where *players* is the number of unlocked accounts with more than 1 dragon kill. If a city's creatures reach 80% of its `breachpoint` (default 1000), its wall hitpoints drop by `creatures × damagemultiplier` on each spawn. At each server new day the global `spawnrate` and every city's `spawnrate` are re-rolled at random between 1 and 200%.

**Village.** With `testmode` on (the default) nothing is shown and no breach happens, though spawning still runs. With it off:
- A "Reinforce the Defences" link is added under the gate nav.
- If creatures exceed the breach point and also exceed the wall hitpoints, the player is redirected into the breach fight. Exception: a player who has just resurrected is sent to the world map instead, and players under level 10 with 0 DKs are exempt unless they set the `user_optin` pref.
- Otherwise a threat-level description is shown for NewHome, Kittania, New Pittsburgh, Squat Hole and Pleasantville (the other cities have empty placeholders), plus the wall hitpoints. At the two highest levels (80%+ of breach point) it blocks many town navs (bank, gypsy, stables, council offices, local shops of other II modules). New players get a "Rookie tip" above 50%.

**Reinforcing walls.** Uses the stamina action "Reinforcement" (installed with costs 5000 down to 2000, class Building). Each go:
- If the town is breached there is a 20% chance a monster interrupts and a fight starts.
- A roll of 1–100 above the player's current stamina percent is a failure; a further roll above their "red" stamina knocks them out: hitpoints 0, 10% experience lost, all Requisition (gold) lost, sent to `shades.php`. Otherwise the plank just falls off.
- On success the walls gain a random 80–120% of the player's Reinforcement action level (minimum 2), capped at `maxcityhealth`. Links allow 1, 5 or 10 attempts at once.

**Breach fights.** Random forest creatures (buffed with `buffbadguy`) attack one after another. Wins give 1.25–2× the creature's experience; after each win there is a 30% chance of a lull with options to reinforce, look around (rough monster count and a list of other online players in the town), keep fighting or flee to the world map. Running away works 2 in 5 times. Defeat uses `forestdefeat()`. In NewHome a 20% chance per round adds a special companion (Mister Stern or Corporal Punishment) once per onslaught; they leave after a few rounds.

**Requisition payouts.** Every battle victory while in a city removes one creature from it and changes the gold reward: ×0.75 under 100 creatures, ×1.5 between 701 and 999, ×2 above 1000.

**Council offices.** Inside the council offices a readout lists every city's threat level.

## Settings
| Setting | Description | Default |
|---|---|---|
| difficulty | Difficulty slider – lower numbers spawn more monsters | 100 |
| spawnrate | Today's creature spawn rate as a percentage of normal (re-rolled daily) | 100 |
| spawnevery | Spawn creatures every x seconds | 600 |
| lastspawn | Timestamp of last monster spawn | 0 |
| testmode | Test mode: no output, no breaches | 1 (on) |
| damagemultiplier | Damage multiplier for outpost walls | 1.0 |
| maxcityhealth | Maximum wall hitpoints a city can have, -1 for no limit | 100000000 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| info | Serialized array (companions met this onslaught, escape text, rounds) | array() |
| justresurrected | Just resurrected; don't drop into a breached outpost | 0 |
| user_optin | Opt in to invasions before passing level 10 of the first DK | 0 |

City prefs (`prefs-city`, stored as objprefs of type `city`):

| Preference | Description | Default |
|---|---|---|
| breachpoint | Creatures needed before the walls take damage | 1000 |
| defences | Wall hitpoints | 1000000 |
| spawnrate | Today's spawn rate for this outpost (%) | 100 |
| creatures | Creatures currently stalking the outpost | 0 |
| onslaught_started | Timestamp the onslaught began (unused) | 0 |
| info | Outpost onslaught info array (unused) | array() |

## Hooks
- `village` – runs spawning, shows threat text and wall hitpoints, blocks navs, forces breach fights.
- `newday` – clears this-onslaught companion list, sets `justresurrected`.
- `newday-runonce` – re-rolls global and per-city spawn rates.
- `battle-victory` – removes one creature from the current city and scales the gold reward.
- `alternativeresurrect` – sets `justresurrected` (Improbable Island hook).
- `worldnav` – clears `justresurrected` (worldmapen hook).
- `counciloffices` – shows the threat readout (counciloffices module).
- `creatureencounter` – registered but has no handler.

## Database & files
- Reads the `cityprefs` table and uses objprefs for each city; reads `accounts` and `creatures`.
- Includes `modules/cityprefs/lib.php` (present) and `modules/staminasystem/lib/lib.php` (present, but it only loads Improbable Island's core `lib/stamina/stamina.php`, which is not in this repo; the install function needs it).
- Uses `vagueify()` from `lib/dialogue.php`, an Improbable Island core file not in stock LotGD or this repo.

## Notes
- Needs from Improbable Island: staminasystem (actions and stamina functions), cityprefs, worldmapen (`op=beginjourney`), counciloffices, the `alternativeresurrect` hook and `lib/dialogue.php`. The city names, flavour texts and blocked links are all II-specific. Porting to stock would be a substantial rewrite.
- `testmode` defaults to on, so after install the system silently counts monsters but does nothing visible until an admin turns it off.
- Spawning only happens when someone loads a village, and an idle period does not catch up.
- Payout thresholds disagree with the council readout text ("doubled" above 900; code doubles above 1000), and the higher payouts are applied even when the city is breached although the text says otherwise. A count of exactly 900 leaves the readout's condition text unset (or carried over from the previous city).
- The exhaustion knock-out sets hitpoints to 0 and links to `shades.php` but does not set `alive` to false.
- Companion stats use `$session['user']['defence']` (misspelled), so their defense is always 0. `$noreinforce` is never set.
- `onslaught_hascompanion()` checks for nine companion names but only two are ever created.
- The "look around" query puts the player's location into SQL unescaped; the value comes from the session (admin-defined city names), so it is not player-controlled.
