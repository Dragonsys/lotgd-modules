# Newbie Island

`classic-lotgd/newbieisland.php` · **Category:** General · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None (works with `cities` for travel/home city)

## Summary
Puts new characters in a separate, simplified starting village ("Isle of Wen") with extra turns, healing and no death until they choose to leave. Most other modules are hidden there to keep things simple.

## What it does
- **Who is placed there:** any character with 0 dragon kills, level 5 or lower, who has not left the island yet is moved to the island on new day and on village views.
- **Village:** custom description, title and chat section (`village-newbie`, or the main village chat if `chatiscentralvillage` is on). Blocks PvP, Lodge, gypsy, pavilion, inn, stables, gardens, rock, clans, mercenary camp, Hall of Fame and all `runmodule.php` navs (training stays). Adds "Leave <island>" under Village Gates.
- **Module blocking:** while on the island all modules are blocked except a hard-coded allow list (tutor, the four core races, four core specialties, advertising, funddrive, customeq, expbar, healthbar, serversuspend, timeplayed, collapse, mutemod, faqmute, extlinks, pvpimmunity, deputymoderator, unclean, stattracker; `cities` only on the petition page). The grotto is never blocked.
- **New day:** +half the default `turns` setting (rounded) as extra forest turns, and a permanent "newbiecoddle" buff that heals the player 1 HP per round when below max.
- **Forest:** "thrill" and "suicide" searches and the outhouse are blocked. At level 5+ forest searching is blocked entirely with a message to move on.
- **Death:** dying in a forest fight on the island sends the player to a fairy who revives them at 1 HP in the village (no loss).
- **Leaving:** the shore page warns it is one-way. Building the raft sets `leftisland`, moves the player to their `cities` home city (and marks them as that city's newest player) or the main village.
- PvP counts on the island are reported as handled (no PvP there). Superusers with Edit Users get a "Go to <island>" travel nav.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagename | Name for the newbie island | Isle of Wen |
| chatiscentralvillage | Is chat actually tied to the central village | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| leftisland | Left the newbie island | 0 |

## Hooks
- `everyhit-loggedin` (priority 25) — re-checks placement on newday.php and blocks modules on the island.
- `newday` — extra turns and healing buff.
- `villagetext` — island village text, chat section and nav blocking.
- `village-desc` — adds the Leave nav.
- `forest` — blocks dangerous searches; blocks all searching at level 5+.
- `battle-defeat` — intercepts forest deaths for the fairy revival.
- `travel` — superuser travel nav.
- `validlocation` — registers the island as a location (when `cities` is active).
- `moderate` — adds the island chat to the moderation list.
- `changesetting` — renames the location for all accounts and `cities` home cities.
- `pvpcount` — marks the island as handled.
- `scrylocation` — removes the island chat from scrying when chat is central.
- `stabletext`, `charstats` — registered but not handled.

## Database & files
None. Uninstall moves everyone on the island to the main village.

## Notes
- The uninstall SQL uses the village names without escaping (a name with an apostrophe breaks it); `changesetting` does escape.
- The `changesetting` SQL for `cities` is missing a space before `AND` (`'homecity'AND`); MySQL still parses it.
- Modules not on the allow list do not work on the island at all; new race/specialty modules need adding to the list in code.
- Placement only forces players onto the island; it never moves them off. A player past the rules (level 6+ or a DK) still has to use the raft to leave. Forest searching stops at level 5, so the raft is the intended exit.
