# Fruit Orchard

`classic-lotgd/orchard.php` · **Category:** Village · **Version:** 2.0 · **Author:** Spider, Billie Kennedy, modified by Lonny Luberts
**Requires:** None (optional tie-ins: cellar, darkalley)
**Source:** orchard.zip from dragonprime-reborn.ca

## Summary
A long-running seed quest: the orchard keeper Elendir tells the player where to find each of ten fruit seeds in turn; each planted seed grows into a tree that later lets the player eat fruit for extra hitpoints once a day. Includes a "best tree" ranking. This is the old 2.0 version, not the later "Orchard XL" (see orchardconvert).

## What it does
- **Village nav** "Fruit Orchard" in the city set by `orchardloc`.
- **Orchard**: enter the Hollow Tree (Elendir), explore the orchard (paged list of players' best trees, 15 per page), or visit your own trees.
- **Asking about seeds** sets the next seed the player is hunting (tree level + 1). Seed sources:

| # | Seed | Where |
|---|---|---|
| 1 | Apple | cellar event (if cellar active), else forest monster |
| 2 | Orange | forest special event |
| 3 | Pear | a specific forest monster of the player's level |
| 4 | Apricot | buy from Cedrick at the Inn: 10 gems + 10,000 gold |
| 5 | Banana | "Abandoned House" in the Dark Alley (if darkalley active), else monster |
| 6 | Peach | Ramius in the graveyard: costs 100 favor |
| 7 | Plum | search the stables (capital city only) |
| 8 | Fig | a specific forest monster |
| 9 | Mango | Dark Alley shady salesman for 1000 gold (if darkalley active), else forest event |
| 10 | Cherry | found automatically at the next dragon kill |

- "Monster" seeds: Elendir names a random creature of the player's current level; killing that creature in the forest drops the seed. If the player's level changed, he picks a new creature.
- **Planting**: show the seed to Elendir; the tree takes `growth` days (default 10). Only one tree grows at a time. When it finishes, the "tree" level goes up by one.
- **Pick fruit**: once per day, heals `tree level x 10` hitpoints (can exceed max HP).
- Optional Hall of Fame page "Trees" and a "Tree" line in the character stats (`user_stat`).

## Settings
| Setting | Description | Default |
|---|---|---|
| growth | Days for a tree to grow | 10 |
| everyday | Trees grow every day (not only when the player logs in) | 0 |
| orchardloc | City the orchard is in | capital |
| usehof | Use Hall of Fame | 1 |
| perpage | Trees per page in Hall of Fame | 15 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seed | Level of the seed being searched for | 0 |
| found | Seed found but not yet planted | 0 |
| tree | Level of best tree | 0 |
| treegrowth | Days left for current tree | 0 |
| monsterid / monsterlevel / monstername | Creature carrying the seed | 0 / 0 / (empty) |
| hadfruittoday | Ate fruit today | 0 |
| user_stat | Show tree in stat bar | 1 |

## Hooks
- `changesetting`: follows village renames.
- `village`: orchard nav.
- `newday`: resets daily fruit; in "login" mode counts down growth and raises `tree` when done.
- `newday-runonce`: in `everyday` mode counts down growth for all players with direct SQL.
- `ale`: "Ask about fruit seed" at the Inn bar (seed 4).
- `stables-nav`: "Search for fruit seed" (seed 7).
- `dragonkilltext`: cherry seed (seed 10).
- `battle-victory`: drops the seed from the named creature.
- `mausoleum`: "Ask Ramius about Seed" (seed 6).
- `darkalley` (only registered if darkalley was active at install): "Abandoned House" nav, blocks the darkalley module's own abandoned house.
- `footer-hof`, `charstats`.
- Event hooks `forest` (always), `darkalley` and `cellar` (if those modules were active at install): chance 100 when the player's current seed matches, else 0.

## Database & files
No tables. Code is split into `modules/lib/orchard.php` (run pages), `modules/lib/orchard_event.php` (events) and `modules/lib/orchard_func.php` (helpers). Readme with the seed table: `modules/orchard/readme.txt`.

## Notes
- `orchard_event.php` uses bare words as case labels (`case cellar:`, `case forest:`, `case darkalley:`). PHP 7 treats them as strings with a warning; PHP 8 throws a fatal "Undefined constant" error, so all orchard events break on PHP 8.
- In `everyday` mode the first tree never counts: `newday-runonce` raises `tree` with an `UPDATE` on the existing pref row, but a player at tree 0 has no `tree` row yet, so nothing is updated.
- Without the cellar module, seed 1 gives a 100% forest event that prints nothing (the event text only handles seeds 2 and 9); the apple seed must come from the monster instead.
- The trailing `addnav("Back to HoF")`, `villagenav()` and `page_footer()` at the end of `lib/orchard.php` run for every op, so ops that already ended the page get extra navs; `elseif ($op="hof")` and `elseif ($subop="buy")` are assignments, so any unknown op shows the HoF.
- The explore/HoF queries use unprefixed `module_userprefs.value` / `accounts.name` in the column list and break if a table prefix is configured.
- Picking fruit can raise hitpoints above maximum.
- Several steps (Cedrick purchase, Ramius favor, stables) do not check the seed or cost again on the final page and depend on the core's navigation checks.
