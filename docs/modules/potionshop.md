# The Potion Shop

`classic-lotgd/potionshop.php` · **Category:** Potions · **Version:** 1.0 · **Author:** CortalUX
**Requires:** None (useless without potion modules that hook into it)
**Source:** potionpack.zip from dragonprime-reborn.ca

## Summary
A shared village shop that lists potions supplied by CortalUX's potion modules (movepotion, homepotions, marriagepotion, dartpotion, deathdoorpotion, etc.). On its own it shows an empty list and a commentary area.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the Potion Shop.

## What it does
- Adds "Magical Potion Shoppe" to the village market nav, either in every village or only in the `place` village when `hook` is on. With `pMove` on, the shop moves to a random valid village each new game day.
- The shop page shows a table built from the `potionshop-list` hook: name, effects, cost (gold), availability and a Buy link. The Buy link appears only if the player has enough gold; otherwise "Too expensive...". Potion modules may also add a nav under "Buy Potions".
- The page has a commentary section ("potionshop", "mutters") and a "Return to the Counter"/village nav provided via its own `potionshop-navs` hook.
- Adds a DHTML tooltip script (Dynamic Drive) to every page header, used for the "This costs N gold" hover.
- The `checkuserpref` hook hides the player pref unless the `backpack` module is active and the player has potions.
- Install: the archive contains `modules/potionshop/potionpack/images/<module>/potion.gif` and `potionclear.gif` for the other potion modules; copy those image folders into the game root as the readme (`modules/potionshop/potionpack/readme.txt`) says ("copy every folder into your main folder").

## Settings
| Setting | Description | Default |
|---|---|---|
| adminPotion | Admins (user editors) have access to all potions | 1 |
| hook | Hook the shop to a single place | 0 |
| place | Shop location if hooked to one place | server village name |
| pMove | Shop moves randomly each day | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| check_show | Show potion info in the backpack | 1 |

## Hooks
- `checkuserpref`: show the pref only with `backpack` and potions owned.
- `newday-runonce`: random relocation when `pMove` is on.
- `changesetting`: follows a renamed capital village.
- `potionshop-navs` (priority 1): shop navigation.
- `everyheader` (priority 1): tooltip CSS/JS on every page.
- `village`: shop nav link and line of text.
- `moderate`: registers the commentary section.

Provides hooks `potionshop-talk`, `potionshop-navs`, `potionshop-list` for other modules.

## Database & files
No tables. Commentary section `potionshop`. Bundled images in `modules/potionshop/potionpack/images/`.

## Notes
- `elseif ($val['link']='')` is an assignment, so "This potion isn't in stock" is never shown; potions with no link show "Too expensive...".
- `allowanonymous` is set to true although nothing needs it; logged-out visitors can open the shop page.
- The tooltip script is injected into every page header, even where the shop is not shown.
- Reads `potions`/`freepot` prefs in its own namespace that it never defines (likely meant for a potion module).
