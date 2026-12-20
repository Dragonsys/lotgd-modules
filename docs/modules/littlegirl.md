# Lost Little Girl

`classic-lotgd/littlegirl.php` · **Category:** Forest Specials · **Version:** 1.46 · **Author:** defproc, fixes by DaveS, kickme and SexyCook
**Requires:** None (supports alignment)
**Source:** littlegirl.zip from dragonprime-reborn.ca

## Summary
Based on a LORD2 event: the player meets a lost girl in the forest and can escort her. After a number of forest wins, a village or inn event reunites her with her mother for a reward. Dying while escorting her (or killing her, if allowed) causes "guilt" that costs forest fights on following days.

## What it does
- **Forest event** (weight 100): a girl (random name from `names`) asks for help. "Help her" starts the escort; "Ignore the brat" does nothing.
- **While escorting**: the forest and village descriptions show "Little X is humming" with a "Talk to her" link. If `cankill` is on, talking offers "Kill her". The same forest event instead becomes a rest: she makes a daisy chain, the player is fully healed and gets an "Inspiration" buff (attack ×1.08, defense ×1.02, 15 rounds).
- **Each forest/PvP win** counts toward `killsneeded` (default 8). After that, a village or inn event (weight 90) finds her mother. The player can:
  - **Take the money**: `goldreward` + `goldper` × level gold and `gemsreward` + `gemsper` × level gems (defaults: 100 + 50.43/level gold, 2 + 0.13/level gems), +1 alignment, news line.
  - **Refuse**: +3 charm, +3 alignment, guilt reduced to 28%, and an "Unselfishness" buff (defense ×1.05, 20 rounds, survives new day).
- **Losing a battle** (not training) or reaching the shades/graveyard while escorting: she is lost, `loseguilt` days of guilt (default 2) and a news line. On the next shades/graveyard visit her ghost appears and the player loses 10–40% of soulpoints.
- **Killing her** (if allowed): +1 experience, -1 charm, -5 alignment, `killguilt` days of guilt (default 4), news line ("reported missing").
- **Guilt**: each new day with guilt > 0, the player loses 2 forest fights and guilt goes down by 1.
- Provides hooks `littlegirlacceptpay` and `littlegirlrefusepay` for other modules.

## Settings
| Setting | Description | Default |
|---|---|---|
| names | Possible names for lost girls (comma separated) | Lizzie,Nicole,Lisa,Annie,Kathy,Lorraine,Ellie,Shannon,Katie,Lucy,Melissa |
| cankill | Allow players to kill the girls (LORD2 style) | 0 |
| killguilt | Guilt days per kill | 4 |
| loseguilt | Guilt days for dying and leaving a girl behind | 2 |
| goldreward | Base gold reward | 100 |
| gemsreward | Base gem reward | 2 |
| goldper | Additional gold per level | 50.43 |
| gemsper | Additional gems per level | 0.13 |
| killsneeded | Creatures to defeat before meeting the mother | 8 |
| maxage | Maximum displayed age of lost girls (6–16) | 12 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| name | Name of current child, if any | (empty) |
| lastgirl | Name of most recently killed/failed child | (empty) |
| guilt | Days of guilt remaining | 0 |
| guiltreadon | Was the last girl "killed" or "failed" (see Notes) | (none) |
| defeatname | Girl whose ghost may appear in the shades | (none) |
| creaturekills | Creatures defeated since meeting the girl | 0 |
| kills | Girls killed (lifetime) | 0 |
| lastsaved | Name of the last girl saved | (none) |

## Hooks
- `forest`, `village-desc` – "humming" line and talk link.
- `battle-victory` – counts wins.
- `battle-defeat` – loses the girl, adds guilt.
- `shades`, `graveyard` – ghost and soulpoint penalty; also loses the girl if still escorted.
- `newday` – guilt penalty and countdown.
- Event hooks `forest` (100), `village` and `inn` (90 when ready).

## Database & files
None.

## Notes
- The reward can be repeated without limit (the forest event weight is 100), so with defaults it is a steady source of 2+ gems per 8 forest fights.
- The daisy-chain rest says it costs a forest fight but does not deduct one.
- The code uses pref `guiltreason`, but the declared pref is misspelled `guiltreadon`, so it does not show in the editor.
- `$addgems` is undefined in the refuse and kill branches (adds 0); `$sirmadam` is undefined in the kill dialogue. `set_module_pref("creatureskilled",0)` writes an unused pref.
- Turns can go negative from the guilt penalty.
