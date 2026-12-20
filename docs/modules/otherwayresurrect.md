# Other Way Resurrection

`classic-lotgd/otherwayresurrect.php` · **Category:** Shades · **Version:** 1.0 · **Author:** Seekey - based on Alternative Resurrection by Maeher
**Requires:** None
**Source:** otherwayresurrect.zip from dragonprime-reborn.ca

## Summary
Adds a cheaper alternative resurrection from Ramius in exchange for a weakened, smelly body: low hitpoints, lost turns and charm, a combat debuff, and (optionally) no forest or PvP for the rest of the day. Can also hide the normal resurrection. A brace error makes it misbehave when `charmlost` is 0.

## What it does
- In the graveyard "question Ramius" favor list, players with at least 10 favor see "Other Way (N favor)", N = `favorcost` (default 10).
- Resurrection:
  - Spends `favorcost` favor, increments resurrections.
  - Hitpoints set to `hppercentage` % of max (default 1%, minimum 1).
  - If `turnsblock` (default on) turns are set to 0; otherwise turns are set to `turnsremaining`.
  - Loses `charmlost` charm (default 3) if charm > 0.
  - 15-round buff "Resurrection Side Effects": attack and defense x0.6.
  - News entry; `altressurected` set for the rest of the day; "Return to the living" leads to `shades.php`.
- For the rest of the day, in the village: turns are reset to 0 on every village view (if `turnsblock`), and the forest and PvP navs are blocked (if `blockfor` / `blockpvp`).
- If `blockressurect` is on, the normal "resurrection" nav in the graveyard is blocked.

## Settings
| Setting | Description | Default |
|---|---|---|
| hppercentage | Percent of HP restored (1-100) | 1 |
| turnsblock | Resurrected player loses all turns | 1 |
| turnsremaining | Turns left if the above is off | 5 |
| charmlost | Charm lost | 3 |
| favorcost | Favor cost | 10 |
| blockfor | Block forest after resurrection | 1 |
| blockpvp | Block PvP after resurrection | 1 |
| blockressurect | Block the normal resurrection | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| altressurected | Used the alternative resurrection today | 0 |

## Hooks
- `ramiusfavors`: adds the nav, optionally blocks normal resurrection.
- `village`: zeroes turns, blocks forest/PvP while `altressurected` is set.
- `newday`: clears `altressurected`.

## Database & files
None.

## Notes
- **Brace bug:** the `if ($charmlost>0) {` block is not closed before `} else {`, so the "not enough favor" branch is attached to the charm check. When `charmlost` is 0 the player is resurrected (favor, HP, turns applied) but then sees "You do not have enough favor", gets no buff/news, and `altressurected` is not set. When favor is below 10 the page is blank (no header or navs).
- The nav is shown at 10 favor regardless of `favorcost`; with a higher cost, favor can go negative.
- `$deathoverlord` is used in the first output line before it is assigned (blank name).
- With `turnsremaining` = 1 the turns are not actually set (only the message is shown).
- The module only restores hitpoints and returns the player to `shades.php`; unlike the core resurrection it does not go through `newday.php` or set `alive` itself.
