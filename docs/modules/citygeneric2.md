# City - Generic 2

`classic-lotgd/citygeneric2.php` · **Category:** Cities · **Version:** 1.01 · **Author:** Billie Kennedy, modified by DaveS
**Requires:** cities 1.0
**Source:** Cities__citygeneric0.zip from dragonprime-reborn.ca

## Summary
A configurable extra city (default name Geneva) for the cities travel system, with optional DK and Lodge-point access rules, optional "open to everyone" days, and per-service blocking. citygeneric1, citygeneric2 and citygeneric3 are identical apart from their module name and default village name (Corinvale, Geneva, Teserac).

## Resurrection compatibility
**Not planned for conversion.** It is identical to `citygeneric1` apart from the default city name, and only `citygeneric1` will be converted.

## What it does
- **Travel**: the city appears under More Dangerous Travel for players with at least `mindk` DKs who also have access. Access is granted when `points` is 0, when `points` is 1 and the player's total donation points are at least `cost`, when the player has bought a pass, or when the city is "open" today. If `travel` is Restricted, the link only appears in the `travelfrom` city. SU_EDIT_USERS users always get a superuser travel link.
- **Lodge access modes** (`points`):
  - 0: none needed; 1: minimum donation points received (not spent);
  - 2: one-time purchase; 3: purchase lasting `xdays` new days; 4: purchase lasting until the next dragon kill.
  - For modes 2–4 the Lodge offers a pass for `cost` points (checked against unspent points and `mindk`). The points description page explains the rule.
- **Open days** (`allowaccess`): every `chance` new days, or with a `chance`% roll each game day, the city is opened to everyone meeting `mindk`, with a news line. If `announce` is on, other villages show an announcement banner.
- **In the city**: custom village text (with a "donate at the Lodge" hint for players without a pass), its own chat section `village-citygeneric2`, and optional blocking of the lodge, weapons, armour, clan, PvP, forest, bank, gardens, gypsy and dwellings. When travel is Restricted the cities module is blocked and the gate shows "Travel to <travelfrom>/<travelto>" links instead.
- PvP texts mention the campfire in this city. Renaming moves players' locations; uninstall moves everyone in the city to the capital.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the village | Geneva |
| blocklodge | Hide the lodge here | 0 |
| blockweapons | Hide the weapon shop | 0 |
| blockarmor | Hide the armour shop | 0 |
| blockclan | Hide clan entry | 0 |
| blockbank | Hide the bank | 0 |
| blockforest | Hide the forest | 0 |
| blockgypsy | Hide the gypsy tent | 0 |
| blockpvp | Hide PvP | 0 |
| blockgardens | Hide the gardens | 0 |
| blockdwellings | Hide dwellings access | 0 |
| travel | Travel restricted to set start/leave locations (Unrestricted/Restricted) | 0 |
| travelfrom | If restricted: where you can travel from | capital |
| travelto | If restricted: where you can travel to | capital |
| points | Lodge access mode (0–4, see above) | (none) |
| xdays | Days a mode-3 pass lasts | 20 |
| cost | Lodge points required/cost | 20 |
| mindk | Dragon kills needed for access | 0 |
| allowaccess | Open to all: No / every X new days / random chance | 0 |
| announce | Announce open days in other villages | 0 |
| chance | X new days or X in 100 chance | 10 |
| counter | New days since the last opening | 0 |
| open | Is the city open to everyone today | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| donated | Has bought access to this city | 0 |
| counter | New days since buying a mode-3 pass | 0 |

## Hooks
- `newday-runonce`: decides whether the city is open today.
- `newday`: expires mode-3 passes.
- `dragonkill`: expires mode-4 passes.
- `villagetext`: city text and blocking.
- `village`: restricted travel links and the open-day announcement.
- `travel`: travel links.
- `validlocation`, `moderate`: location and chat section.
- `changesetting`: renames the location.
- `lodge`, `pointsdesc`: pass purchase and description.
- `pvpstart`, `pvpwin`, `pvploss`: PvP texts.
- `mountfeatures`: registered but not handled.

## Database & files
Updates `accounts.location` on rename/uninstall. No tables.

## Notes
- **Bug:** the per-player `counter` is not reset when a mode-3 pass is bought or expires, so a second pass expires on the very next new day.
- The `confirm` step of the purchase does not look at points or DKs again and trusts the links that lead to it. Its debuglog line uses an undefined `$city` variable, so the city name is missing from the log.
- The city name is put into travel URLs without `urlencode()`.
- The announcement banner is shown in other villages whenever `announce` is on, even on days the city is not open.
