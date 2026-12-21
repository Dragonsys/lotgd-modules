# Dragonkill Sum Display

`classic-lotgd/dksum.php` · **Category:** General · **Version:** 1.0 · **Author:** Chris Vorndran, idea by Robert
**Requires:** None
**Source:** dksum.zip from dragonprime-reborn.ca

## Summary
Shows a line on the login page with the total number of dragon kills on the server, worded like "Soaring high over {city}, you can see {count} Dragon banners whipped about in the wind."

## Resurrection compatibility
**Not planned for conversion.** It only shows the total dragon kills as a line on the login page.

## What it does
- On the index page, prints `string` with `{city}` replaced by the main village name, `{count}` by the sum of all players' dragon kills, and `{type}` by `type`, in the chosen colour.

## Settings
| Setting | Description | Default |
|---|---|---|
| color | Color of text | `3 (Dark Cyan) |
| string | String that is displayed (use {city}, {count}, {type}) | Soaring high over {city}, you can see {count} Dragon {type} whipped about in the wind. |
| type | How DKs are shown (e.g. skulls, teeth) | banners |

## Player preferences
None.

## Hooks
- `index` – prints the line.

## Database & files
Sums `accounts.dragonkills` on every index page view.

## Notes
- "Bright Cyan" in the colour list uses the same code as Dark Cyan.
