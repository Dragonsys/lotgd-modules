# Default Commentary Color Selection

`classic-lotgd/defaultcolor.php` · **Category:** General · **Version:** 1.11 · **Author:** Joshua Ecklund
**Requires:** None
**Source:** defaultcolor.zip from dragonprime-reborn.ca

## Summary
Lets each player choose a default colour code that is automatically put in front of their chat lines, and a separate one for emotes.

## What it does
- Players set two preferences (in their preferences page): a colour code for normal commentary and one for emotes, e.g. `` `@ ``.
- When they post, the commentary line is prefixed with their colour. Emotes (`:`, `::`, `/me`) get the emote colour inserted after the emote marker.
- Codes must start with a backtick; anything else is ignored.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_color | Default colour code for commentary | (empty) |
| user_emote | Default colour code for emotes | (empty) |

## Hooks
- `commentary` – prefixes the posted line with the chosen colour.

## Database & files
None.

## Notes
- Uses `$string{0}` curly-brace string offsets, which are a fatal error in PHP 8.
- The emote colour is only applied when a commentary colour is also set (the outer check requires `user_color`).
