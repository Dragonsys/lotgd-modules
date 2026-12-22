# Freya's Fjord

`classic-lotgd/ffjord.php` · **Category:** Valhalla · **Version:** 1.1 · **Author:** Robert/Talisman, Valhalla Modifications by Kalisiin
**Requires:** None (uses the Valhalla module's Ancient Hall)
**Source:** ValhallaTenPack.zip from dragonprime-reborn.ca

## Summary
A flavour-only location for the Valhalla afterlife: a "Freya's Fjord" link in the Ancient Hall leads to a page of nine idle activities with no game effect. A Valhalla reskin of the "something to amuse players while dead" graveyard modules.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- Adds "Freya's Fjord" under "Places" in the Valhalla Ancient Hall.
- Nine options, each just prints a text: finger wrestle, grab a shovel, flip a coin, hum a tune, pick up rocks, read etchings, read another etching ("Kilroy wuz here"), sit down, walk around.
- "Read etchings" picks one of eight lines at random; four of them use the settings below (three "X was here" names and a custom message).
- "Return to Ancient Hall" goes to `runmodule.php?module=valhalla&location=ancienthall`.
- No rewards, costs or limits.

## Settings
| Setting | Description | Default |
|---|---|---|
| who1 | First name written on the wall | Sir Robert of Camelot |
| who2 | Second name written on the wall | the Talisman |
| who3 | Third name written on the wall | Empress Kalisiin of Kujita |
| message | Your own message on the wall | It's a good day to die |

## Player preferences
None.

## Hooks
- `ancienthall`: adds the nav link (hook provided by the valhalla module).

## Database & files
None.

## Notes
- No `requires` entry for valhalla even though it only works with it.
