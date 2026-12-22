# Clan Colliseum

`classic-lotgd/colliseum.php` · **Category:** Clan · **Version:** 1.1 · **Author:** Kalazaar
**Requires:** None
**Source:** colliseum.zip from dragonprime-reborn.ca

## Summary
A turn-based clan cooperative fight: officers register a battle, 3–10 clan members sign up, and they take turns (one hit each, passed along by mail) against a huge arena monster. Winning clans earn Clan Points shown in the Hall of Fame. As shipped, players cannot reach their battle turn (see Notes), so it is not playable without fixes.

## What it does
- **Village** (gate nav in `colloc`): "Colliseum" -> "The Colliseum".
- **Clan members**: "Sign up for a Battle" (one of the clan's up to three open battles, 10 slots each; one battle at a time per player) and "Rules and Guidelines".
- **Officers and leaders** also get:
  - "Register a Battle" (max 3 open battles per clan).
  - "Check battles due to Start": a battle with at least 3 sign-ups can be started; it creates a random monster (Basilisk, Cerberus, Cyclops, Chimera or Manticore) with 50,000–60,000 HP and 150–250 attack/defense, and mails the first fighter. A battle that fills all 10 slots is meant to start automatically.
  - "Skip Player": passes the turn on from a member who has not acted within 3 hours.
- **A turn**: the fighter sees their arena stats (fixed 300 attack/defense, +5 to +50 by dragon kills; the character's own stats and buffs are ignored) and attacks once. Damage is a formula of random rolls; 2 in 15 hits add a bonus of 2% of the monster's current HP. Negative results are a "riposte" that does not actually hurt the player. The next fighter in order is mailed.
- **Victory**: news line, every fighter is mailed, and the clan gets Clan Points (number of fighters + 1, plus 3–5 depending on clan size).
- **Hall of Fame**: "Clan Points" lists the top 25 clans.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Arena name | The Colliseum |
| colloc | Where the arena appears | main village |
| list | How many on HoF (unused; HoF is fixed at 25) | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| collreg | Registered in colliseum (no / yes / attack) | |
| cbattleid | Current battle id | |
| clasthit, cbonushit | Last hit / bonus hit (unused) | 0 |
| idno | Fighter's slot number (1–10) | |
| colldate | When the player's turn started | |

Clan objpref `clanwins`: Clan Points.

## Hooks
- `village`: arena nav (and a battle nav, see Notes).
- `header-hof`: "Clan Points" nav.
- `changesetting`: follows a village rename.

## Database & files
Table `colliseum` (battleid, type, id1–id10 fighters, clan, creature, chp, catk, cdef, day, inprogress), created with `synctable` on install, dropped on uninstall. Run code in `modules/colliseum/colliseum.php` (duplicate in `modules/colliseum/colliseum/`).

## Notes
- The "Colliseum Battle" village nav is only added when `collreg == 5` (the code sets 1 for "your turn") and points to `module=colliseum.php`, so fighters never get a link to `op=battle`. Turns cannot be taken without fixing this.
- Auto-start when the 10th player signs up uses invalid SQL (`UPDATE ... SET (cols) VALUES (...)`), so the battle is never started that way.
- Slot 8's `cbattleid` is saved to an undefined account (`$id1`). `if ($idno=10)` in Skip Player is an assignment, so the turn always goes back to slot 1.
- The start check compares dates using `date("Y-m-d h:m:s")` against an undefined `$row`, so the 1-day wait is not enforced as intended.
- Victory points use the member count of the largest clan in the game, not the fighting clan.
- The attack page does not check whose turn it is; it trusts the links that lead to it.
- Battles that never fill are not cancelled, despite the rules text.
