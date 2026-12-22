# Race - Ninja

`classic-lotgd/raceninja.php` · **Category:** Races · **Version:** 0.1 · **Author:** Gordon McCallum
**Requires:** None (the village needs `cities`)
**Source:** Races__raceninja.zip from dragonprime-reborn.ca

## Summary
A "Shadow Warrior" Ninja race with a level-scaling defense buff and its own valley village, "Shadow Realm". It can be sold for donation points. The advertised gem finds and gold penalty never happen because their hooks are not registered.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Picking this race would lock a player out of the new day. `chooserace`/`setrace` store a race that is not one of the four bundled ones in `accounts.race`, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for every race but Human, Elf, Dwarf and Troll.

## What it does
- **Race choice:** offered once the player has `mindk` dragon kills (default 0) and at least `cost` unspent donation points. Choosing it **spends** `cost` donation points (added to `donationspent`) each time the race is set. Sets the `cities` home city and moves the player there.
- **New day:** permanent "Dark Shadow" buff, `+2 + floor(level/5)` defense (PvP and training).
- **PvP:** a Ninja defender gets `+2 + floor(level/5)` defense and 5% less health.
- **Gems / gold (not working):** code for a `gemchance`% gem find on forest wins below level 15 and `goldloss`% less creature gold exists, but `battle-victory` and `creatureencounter` are not registered.
- **Mine:** `minedeathchance`% (default 20), with a smoke-bomb escape message.
- **Character stats:** "Race: Ninja". **Lodge points list:** shows the DK/donation requirement when set.
- **Village (with `cities`):** dojo valley text, elder clock, rock calendar, chat section `village-Ninja`; standard travel links (not translated).
- Uninstall moves residents to the capital and resets Ninjas to "unknown".

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the Shadow Warrior's village | Shadow Realm |
| minedeathchance | Percent chance to die in the mine | 20 |
| gemchance | Percent chance to find a gem on battle victory | 5 |
| gemmessage | Message shown when finding a gem | `&Your ninja skills have not failed you, you notice a `%gem`&! |
| goldloss | Percent less gold found | 10 |
| mindk | Dragon kills needed before the race is available | 0 |
| cost | Donation points needed (and spent) for the race | 0 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace` — selection, donation cost, home city.
- `newday` — defense buff.
- `pvpadjust` — defender bonus.
- `charstats`, `raceminedeath`, `pointsdesc`.
- `villagetext`, `travel`, `validlocation`, `moderate`, `changesetting` — the village.

## Database & files
No tables.

## Notes
- `battle-victory` and `creatureencounter` handlers exist but are never registered, so no gem finds and no gold penalty.
- The donation cost is charged again every time the race is re-selected (e.g. after each dragon kill).
- The default village name contains a space and is used unencoded in travel URLs; SQL is unescaped.
- No `racenames` hook.
