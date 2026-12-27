# Keep Money

`classic-lotgd/keepgold.php` · **Category:** Dragonkill · **Version:** 1.0 · **Author:** Christian Rutsch
**Requires:** None
**Source:** keepgold.zip from dragonprime-reborn.ca

## Summary
Lets players keep a percentage of their gold on hand and/or in the bank through a dragon kill.

## Resurrection compatibility
**Not planned for conversion.** The game already decides what a dragon kill keeps, so a second setting for gold would only overlap with it. I removed the converted copy.

## What it does
- At the dragon kill, before core resets the account, it saves `howmuch`% of gold on hand (if `gold` is on) and of bank gold (if `bank` is on).
- After the reset it sets the player's gold and bank to the saved amounts and clears the saved values.
- Both options are off by default, so nothing is kept until an admin enables them.

## Settings
| Setting | Description | Default |
|---|---|---|
| howmuch | Percent of gold kept after DK | 50 |
| gold | Keep gold on hand? | 0 |
| bank | Keep gold in bank? | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gold | Saved gold (hidden) | 0 |
| bank | Saved bank gold (hidden) | 0 |

## Hooks
- `dk-preserve` – saves the percentages.
- `dragonkill` – restores them.

## Database & files
None.

## Notes
- The `dragonkill` hook always overwrites gold and bank with the saved values (0 if an option is off). This replaces any starting gold that core or another module set before this hook ran.
- The file starts with the short tag `<?`; it will not load where `short_open_tag` is off.
