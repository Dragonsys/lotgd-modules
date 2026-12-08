# World Map Rally

`improbable-island/modules/hundredpointrally.php` · **Category:** Map · **Version:** 2010-11-16 · **Author:** Dan Hall
**Requires:** worldmapen (Improbable Island version, for `worldXYZ` and map size and the `worldnav` hook)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A race across the World Map: players pay cigarettes (gems) to enter, then must visit 50 coordinates in order and 50 more in any order; the first to finish wins the jackpot. Tied to the Island's world map and to Cyber City 404, and it needs a manual push to start the first rally.

## What it does
- **Village nav (Cyber City 404 only)**: "Rally Headquarters". The receptionist shows when the next rally starts, its jackpot (at least `jackpotseed`) and the entry fee (`joincost` gems). Players with enough gems can join the next rally, or the current one if it is still open; an "explain" page describes the rules.
- Joining costs `joincost` gems; the jackpot of that rally grows by `floor(joincost × 0.75)` (3 with defaults).
- **World map** (`worldnav`): for players in the current rally:
  - standing on the next sequenced point advances them and scores a point; standing on an unvisited unordered point records it and scores a point;
  - shows the direction and distance to the next sequenced point and how many unordered points are hit, with a popup link listing all points and the current rankings (`op=showpoints`);
  - when all points are done the player wins the jackpot, every competitor gets a system mail, their rally prefs are cleared, the rally closes and the next one is scheduled 24 hours later.
- On any world map page, if the next rally's start time has passed, it starts: 100 distinct random coordinates (z = 1) are generated within the world map size, and every signed-up player is mailed and set up.

## Settings
| Setting | Description | Default |
|---|---|---|
| data | Serialized rally data (current, next, last) | array() |
| joincost | Cost to join a rally in cigarettes | 4 |
| jackpotseed | Minimum jackpot for the next rally | 20 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| data | Player's current rally data | array() |
| won | Number of rallies won | 0 |

## Hooks
- `village`: Rally Headquarters link in Cyber City 404.
- `worldnav` (worldmapen hook): progress checks, directions and rally start.
- `charstats`: registered but not handled.

## Database & files
No tables; all state is one serialized module setting. Reads `worldmapen` pref `worldXYZ` and settings `worldmapsizeX`/`worldmapsizeY`. Sends mail via `lib/systemmail.php`.

## Notes
- **No first start:** a start time is only set when a rally is won, so the very first rally never begins unless an admin edits the `data` setting.
- The module sets `override_forced_nav` but calls `do_forced_nav()` itself in every op except `showpoints`, which is read-only; this is safe.
- Win logic: the unordered-point branch declares a win when the player is on sequenced point 50 but has not yet visited it, so the last sequenced point can be skipped. A player standing on sequenced point 50 without all unordered points scores a ranking point on every map refresh.
- The `won` pref is never incremented. The "next rally starts" mail is only sent if more than one player signed up (`> 1`).
- All competitors share one serialized setting with no locking, so simultaneous updates can overwrite each other.
- Defines a global `pointscompare()` function without the module prefix, which could clash with another module.
