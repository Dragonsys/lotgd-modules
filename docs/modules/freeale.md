# Free Ale

`classic-lotgd/freeale.php` · **Category:** Inn · **Version:** 20070207 · **Author:** Anpera, converted by Sixf00t4, modified by CortalUX
**Requires:** drinks 1.1
**Source:** freeale0.zip from dragonprime-reborn.ca

## Summary
Players can pay for a round of ale at the Inn bar; the paid ales are then free for other players (one free ale per player per day). The buyer gets a news line, a bar commentary line and, for larger rounds, some charm.

## What it does
- On install it adds a drink named "Free Ale" to the drinks table (and stores its id). The drink is hidden from the normal drinks menu.
- At the Inn bar (`ale` hook), with no paid ales left: "There are N empty pint mugs" and a **Pay for a Round** nav. With paid ales available: how many are left, who paid for the last round, and a **Free Ale** nav (blocked if the player already had a free ale today).
- **Pay for a Round**: enter a number of ales; each costs level x 10 gold. Refused if the player cannot pay, already paid for a round today, or the number would exceed the empty mugs (`maxales` - `paidales`). On success: gold deducted, `paidales` increased, a commentary line "paid for N Ales!" posted in the Inn, a news line, and +`alecharm` charm if more than `minalecharm` ales were bought.
- **Free Ale**: uses one paid ale and sends the player to the drinks module to drink the Free Ale (effects as configured in the drinks editor; default a "Buzz" buff).
- In the drinks editor it hides the delete link for the Free Ale drink and shows a warning not to delete it.
- Daily reset of `gotfreeale` on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxales | Maximum number of free ales | 10 |
| paidales | Free ales currently available | 0 |
| freeAleID | Id of the Free Ale drink (hidden) | 0 |
| alecharm | Charm received for buying a round | 2 |
| minalecharm | Minimum number of ales bought to gain charm | 5 |
| alebuyer | Who last bought a round (account id) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gotfreeale | Today: 0 nothing, 1 paid for a round, 2 drank free ale, 3 both | 0 |

## Hooks
- `ale`: Inn bar text and navs.
- `newday`: resets `gotfreeale`.
- `header-runmodule`: protects the Free Ale drink in the drinks editor.

## Database & files
Inserts a row into the `drinks` table (drinks module); inserts directly into `commentary` (section `inn`); reads `accounts` (cached as `freeale`).

## Notes
- Uninstall builds `...drinks` + `"WHERE drinkid = ..."` without a space, so the DELETE fails and the Free Ale drink is left behind.
- The install INSERT gives values for every column positionally; if the drinks table has a different column set, it fails and the module stores no drink id.
- Charm is given only when more than (not at least) `minalecharm` ales are bought.
- The `freeale` op doesn't check again that ales are available or that the player hasn't had one today. It counts on the link only being offered when it is allowed.
- The buyer's name is passed to `addnews()` as the format string, so a name containing `%` breaks the news line.
