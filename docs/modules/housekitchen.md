# House Rooms - Kitchen

`classic-lotgd/housekitchen.php` · **Category:** House System · **Version:** 2.56 · **Author:** Rowne-Wuff Mastaile/Lonny Luberts
**Requires:** usechow 1.3, houserooms 2.5
**Source:** housepack-098.zip from dragonprime-reborn.ca

## Summary
Fills the House Rooms kitchen with meals that reduce hunger (Lonny Luberts' usechow module) at the cost of forest fights, and a jar of risky "Power Cookies".

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert the House System or its add-ons; the best ideas are kept for Dwellings ([#277](https://github.com/Dragonsys/lotgd-modules/issues/277)). This one is an add-on for the House System.

## What it does
- **Fix a Snack:**
  - Sandwich – hunger −20, bladder +2, −1 forest fight.
  - Brunch – hunger −45, bladder +3, −2 forest fights.
  - Dinner – hunger to 0, bladder +5, −4 forest fights.
- **Eat a Cookie** (if `pcookieon`): intended as a 1 in `pcookiedie` chance to die, otherwise +`pcookieturn` forest fights.
- No daily limits.

## Settings
| Setting | Description | Default |
|---|---|---|
| pcookieon | Power Cookies enabled | 1 |
| pcookiedie | 1 in ? chance of dying from a cookie | 3 |
| pcookieturn | Turns gained from a cookie | 8 |

## Player preferences
None (sets `houserooms` kitchen prefs, and `usechow`/`bladder` prefs).

## Hooks
- `roomsdefines` – switches on the kitchen prefs.
- `housenavs` – registered, no handler.
- `kitchencontents` – kitchen text and navs.

Hooks it provides: `housekitchennavs`, `housekitchenfoods` (the latter is unreachable, placed after the last `break`).

## Database & files
None.

## Notes
- **Bug:** the cookie reads `pcookiedie` and `pcookieturn` with `get_module_pref` instead of `get_module_setting`, so both are 0: the death roll is `e_rand(1,0)`, which is always below 2, so every cookie kills the player (and would give 0 turns otherwise).
- Meals do not check remaining turns, so forest fights can go negative.
- Same install loop bug as the other house pack modules.
