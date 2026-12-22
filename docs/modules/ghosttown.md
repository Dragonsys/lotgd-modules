# Ghost Town

`classic-lotgd/ghosttown.php` · **Category:** Village · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None declared; relies on the `cities` module for travel and location registration.

## Summary
A Halloween-themed extra village ("Esoterra" by default) with its own village text and nav section names. Access is restricted: players need a per-player permission flag or the admin must open standard travel.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- Registers a city (default name "Esoterra") with `cities`, but only for players allowed in (pref `allow`, the `allowtravel` setting, or the `caravan` module's `canvisit` setting).
- Travel: allowed players get a "More Dangerous Travel" link to the town (always dangerous travel); superusers with Edit Users get a superuser travel link if allowed.
- In the town the village text is replaced with a spooky description using the defaced sign name, a whispered chat section (`village-ghosttown`), renamed nav headings ("Village Gates", "Aisle of Slain Warriors", "Hauntings", "Drunkard's Lane", "Headstones").
- Blocks in the town: lodge, weapons, armor, clan, PvP, forest, gardens, gypsy, bank, and the modules `tynan`, `abigail`, `crazyaudrey`, `icecaravan`. The `cities` module is blocked too unless the player is allowed (so non-allowed players cannot travel out by normal means).
- Adds "Visit the Campsite" (`pvp.php?campsite=1`) under the gates, with custom PvP attack text and news lines mentioning the campfire.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the ghost town | Esoterra |
| defacedname | Defaced name shown on the sign | Eso`^Terron`6 |
| allowtravel | Allow standard travel to town? | No |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allow | Is player allowed in? | No |

## Hooks
- `villagetext` — replaces text, headings, blocks navs/modules when in the town.
- `village` — adds the campsite PvP link.
- `travel` — adds travel links for allowed players and superusers.
- `validlocation` — registers the town as a location.
- `moderate` — adds the town's commentary section to moderation.
- `changesetting` — on renaming the town, moves players' stored location.
- `pvpstart`, `pvpwin`, `pvploss` — custom PvP messages and news in the town.

## Database & files
No tables. Uninstall moves every account located in the town back to the capital.

## Notes
- Meant to be paired with `ghosthut` and other Halloween modules that point at this village; `icecaravan` is blocked here.
- Bug in `validlocation`: it checks `$arg['all']` (typo for `$args`), so the "list all locations" case never registers the town for players who are not allowed.
- The uninstall query puts the town name into SQL without escaping (admin-controlled setting).
- `ghosttown_run()` is empty.
