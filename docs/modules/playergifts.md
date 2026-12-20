# Player Gifting Module

`classic-lotgd/playergifts.php` · **Category:** Donator Rewards · **Version:** 1.0 · **Author:** Talisman, based on Shannon Brown's addgems
**Requires:** None
**Source:** playergifts.zip from dragonprime-reborn.ca

## Summary
Gives every player a one-time gift of gems and/or gold with a message at their next new day, e.g. as a thank-you after a donation drive.

## What it does
- At each player's next new day, if they have not had the gift yet, shows the `message` in a banner, adds the gems and gold, and marks them as gifted. Players created later also get it.
- To run another gift round, the `gotgift` prefs must be cleared (e.g. by reinstalling the module).

## Settings
| Setting | Description | Default |
|---|---|---|
| gems | Gems to give | 2 |
| gold | Gold to give | 0 |
| message | Reason shown | In recognition of players' donations... |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gotgift | Has received the gift | 0 |

## Hooks
- `newday`: hands out the gift.

## Database & files
None.

## Notes
- A hard-coded `gems += 2` runs in addition to the `gems` setting, so players get 2 more gems than configured (4 by default) while the message shows the setting value.
