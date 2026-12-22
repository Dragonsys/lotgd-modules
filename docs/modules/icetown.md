# Ice Town

`classic-lotgd/icetown.php` · **Category:** Village · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None declared; relies on `cities` for travel and location registration. Paired with `icecaravan`.

## Summary
A winter-holiday extra village ("Polareia Borealis" by default) with its own village text, renamed nav headings and a ski-slope PvP area. Reached by normal (dangerous) travel if allowed, or by the Ice Caravan.

## Resurrection compatibility
**Not planned for conversion.** I'm not offering holiday or seasonal modules on Resurrection Enhanced, and this winter-holiday village is one of them.

## What it does
- Registers the town with `cities` when visitable: `icecaravan` season running, standard travel allowed (`allowtravel`, default on), or the per-player `allow` pref.
- Travel: adds a "More Dangerous Travel" link to the town for allowed players, and a superuser link for Edit Users staff.
- In the town: wintry village description, chat section `village-icetown` ("converses"), headings "Village Gates", "Sparring Street", "Avenue of Ice", "Blizzard Lane", "Snowflakes".
- Blocks: lodge, weapons, armor, clan, PvP, forest, gardens, gypsy, bank, and modules `tynan`, `spookygold`, `scavenge`, `caravan`, `clantrees`. `cities` is also blocked unless the player is allowed to travel.
- Adds "See the Slopes" (`pvp.php?campsite=1`) with ski-themed PvP text and news.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the ice town | Polareia Borealis |
| allowtravel | Allow standard travel to town | Yes |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allow | Is player allowed in | No |

## Hooks
- `villagetext` — town text, headings, nav/module blocks.
- `village` — slopes PvP link.
- `travel` — travel links.
- `validlocation` — registers the town.
- `moderate` — adds the chat section to moderation.
- `changesetting` — on renaming, moves players' stored location.
- `pvpstart`, `pvpwin`, `pvploss` — themed PvP text and news.

## Database & files
No tables. Uninstall moves all accounts in the town back to the capital.

## Notes
- Code is a copy of `ghosttown` and shares its bugs: `validlocation` checks `$arg['all']` (typo), and the uninstall SQL doesn't escape the town name.
- Reads a `defacedname` setting that this module doesn't define (leftover from `ghosttown`; passed but unused in the text).
- Comment "Esoterra is always dangerous travel" is a leftover from `ghosttown`.
