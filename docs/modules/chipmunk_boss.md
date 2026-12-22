# Chipmunk Boos

`classic-lotgd/chipmunk_boss.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** ShinobiIceSlayer, based on work by Oliver Brendel
**Requires:** chipmunks 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A boss fight add-on for the `chipmunks` module: follow a gold-stealing chipmunk to its hoard and fight the Giant Chipmunk Boss, whose AI gets angrier and acts more often as the fight goes on. Also shows a "most gold lost to chipmunks" list in the village and on the login page.

## Resurrection compatibility
**Not planned for conversion.** It is a boss for the `chipmunks` joke event, and that event is not planned either.

## What it does
- Forest event, chance 100. The player sees a chipmunk carrying gold:
  - **Sneak away** – meant to be a 1 in 3 chance of a chipmunk stealing up to 94–104 gold, but always steals when the player has gold (see Notes); the amount is added to their `chipmunks` `goldstolen` pref.
  - **Continue** – fight the boss: level +2, attack level+DKs+10, defence level+DKs+15, HP max(level×100, DKs×level).
- **Boss AI** (`modules/chipmunk_boss/AI.php`): each round the boss takes as many actions as rounds elapsed (1 in round 1, 2 in round 2, …). Actions: stare (nothing), eat an acorn to heal 50–100+, rage (+attack/defence), minions pelt for several hits of level/2–level damage, a tickle debuff lowering defence for 10 rounds, or a claw attack up to 1/8 of current HP × rage. Rage (1–10) rises with damage taken in the last round.
- **Win:** gold equal to 1% of a random player's `goldstolen` total (named in the text) and 0–4 gems (from e_rand(-2,4)). News line.
- **Lose:** death, all gold added to the player's `goldstolen`, experience loss meant to be `exp-lose` × experience.
- **Village/login list:** if `village-disp` is on, the village description shows the top `list-num` (default 3) players by gold lost to chipmunks, rounded. The login page always shows it.

## Settings
| Setting | Description | Default |
|---|---|---|
| exp-lose | Fraction of experience lost on defeat (0–1) | 0.1 |
| village-disp | Show the "most gold stolen" list in the village | 1 |
| list-num | How many players to list | 3 |

## Player preferences
None (uses the `chipmunks` pref `goldstolen`).

## Hooks
- `village-desc` (priority 75) – stolen-gold list.
- `index` (priority 100) – same list on the login page.
- Event hook `forest` – chance 100.

## Database & files
- `modules/chipmunk_boss/AI.php` – creature AI script (`creatureaiscript`).
- Reads `accounts` and `module_userprefs` (`chipmunks` / `goldstolen`).

## Notes
- **Bug:** `if($caught=2&&…)` assigns instead of compares, so sneaking away always loses gold when the player has any.
- **Bug:** defeat reads the setting `exp-loss`, but the setting is `exp-lose`, so no experience is lost.
- The victory gold is not taken from anyone (the deduction is commented out), and the text reveals a random player's name.
- When no one has lost gold, `$rows` is undefined and the list loop raises a PHP warning.
- The login page shows the list regardless of `village-disp`.
- The AI prints `debug($badguy)` every round (visible to staff with debug output).
