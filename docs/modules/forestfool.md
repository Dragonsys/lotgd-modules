# Forest Fool

`classic-lotgd/forestfool.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Eth
**Requires:** None
**Source:** forestfool.zip from dragonprime-reborn.ca

## Summary
A silly forest event: a random other player "jumps out of the bushes" and hits the player in the face with a pie, wet trout or similar, and it is reported in the news. Occasionally the fool drops a gem.

## What it does
- Forest event with chance `creepchance` (default 25), once per new day or once per dragon kill (`happenwhen`).
- Picks a random unlocked, living player other than the current one. That player is named as the fool who throws one of: cream pie, tomato, wet trout, baby diaper, smelly sock.
- A news line is posted ("X was smacked in the face with a Y by Z in the forest today!") and there is a 1 in 5 chance the player finds a gem.
- If no other player exists, an unnamed "leering young fop" does it instead (no news, no gem).
- The readme (`modules/forestfool/readme.txt`) only says to drop the file in and activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| creepchance | Chance to appear (0–100) | 25 |
| happenwhen | Happen once per New Day (0) or Dragon Kill (1) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| beenspooked | Has the player had the event already | 0 |

## Hooks
- Event hook `forest` (chance from `forestfool_test()`).
- `newday`: resets `beenspooked` if `happenwhen` is New Day.
- `dragonkill`: resets `beenspooked` if `happenwhen` is Dragon Kill.

## Database & files
None. Reads `accounts` to pick a random player.

## Notes
- `case forest:` uses a bare constant; on PHP 8 this is a fatal "undefined constant" error, so the event crashes on PHP 8.
- Uninvolved players are named in the news as the prankster without their knowledge.
