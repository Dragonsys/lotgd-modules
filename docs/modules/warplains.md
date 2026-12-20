# War Castle Plains

`classic-lotgd/warplains.php` · **Category:** Clan add-on · **Version:** 1.0 · **Author:** CortalUX
**Requires:** cities 1.0
**Source:** warcastleplains.zip from dragonprime-reborn.ca

## Summary
An unfinished skeleton for a clan castle-war map ("The War Plains"). The bundled readme marks it UNSTABLE and in development; most of the game logic is missing and, as written, it breaks pages when enabled. Do not enable on a live server.

## Resurrection compatibility
**Not started.** Would need a complete rewrite: it is unfinished and breaks pages when enabled.

## What it does
- Adds "The War Plains" as a travel destination (via the `cities` module) when `warplains_test()` passes: if the `clanwar` module is active its `warstat` setting must be 2, otherwise `cities` or `worldmap` must be installed; players with the `warban` pref are excluded. Superusers with SU_EDIT_USERS get an extra free-travel link.
- Entering the village while located on the War Plains redirects to `runmodule.php?module=warplains&op=enter`, which shows an empty page titled "The Plains of War" with no navs.
- Adds "Clan Rankings" links (strongest castle, best invaders, miners, demolishers, biggest castle) to the Hall of Fame. These call `warplains_hof()`, which is not defined anywhere, so they cause a fatal error.
- Helper functions for building, finding and demolishing a castle and drawing a map cell exist, but nothing calls them.

## Settings
| Setting | Description | Default |
|---|---|---|
| allowedIn | Are the plains enterable? (if clanwar is active, only during a war) | 1 |
| mCol | Id for mountain colour | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| warban | Is this user banned from making war? | 0 |
| curloc | Current location (view only) | 1,1,1 |

Clan preferences (`prefs-clan`): ident, size (castle size None/Small/Medium/Large), catapult, cannonballs, health, invade, cturns, mining (1), tin, copper, bronze, silver, gold. None are used by the code beyond `ident`.

## Hooks
- `footer-hof`: Clan Rankings links (broken, see above).
- `travel`: adds the War Plains travel link.
- `village`: redirects players located on the plains to the module page.
- `validlocation`: registers "The War Plains" as a location.
- `footer-clan`, `charstats`, `biostat`: registered but not handled.

## Database & files
- Creates table `warplains` (clanid, ident, where); dropped on uninstall. The CREATE uses `TYPE=MyISAM`, which MySQL 5.5+ rejects (needs `ENGINE=`), so install fails on modern MySQL.
- Readme: `modules/warplains/warcastleplains/readme.txt` (copy files, install, activate).

## Notes
- **Breaks pages:** `warplains_dohook()` calls `page_footer()` unconditionally at the end of every hook, including `charstats`, `biostat`, `footer-clan` and `validlocation`. Any page that fires one of those hooks is ended early (the character stats hook fires on nearly every page).
- `warplains_hof()` is undefined; HOF links are fatal errors.
- `override_forced_nav` is set, so `runmodule.php?module=warplains` accepts any request, though the run function does almost nothing.
- The SQL uses `where` as a column name unquoted in WHERE/INSERT clauses (a reserved word, so these queries would fail); `warplains_demolish` uses a comma instead of AND; `warplains_data` reads from an undefined `$result1`.
