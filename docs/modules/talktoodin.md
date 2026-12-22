# Talk Odin

`classic-lotgd/talktoodin.php` · **Category:** Valhalla Specials · **Version:** 1.0 · **Author:** Harry Balzitch (Talk To Ramius), Valhalla modification by Kalisiin
**Requires:** valhalla (Valhalla by Sixf00t4)
**Source:** ValhallaTenPack.zip from dragonprime-reborn.ca

## Summary
A Valhalla version of Talk to Ramius: in the Ancient Halls the player chats with Odin and gains grave fights and favor.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting this Valhalla chat with Odin.

## What it does
- Event in the Valhalla `ancienthall`, chance 100, no choices.
- Gives `gravefightsmin`–`gravefightsmax` grave fights and `favormin`–`favormax` favor.

## Settings
| Setting | Description | Default |
|---|---|---|
| gravefightsmin | Grave fights gained, min | 2 |
| gravefightsmax | Grave fights gained, max | 5 |
| favormin | Favor gained, min | 20 |
| favormax | Favor gained, max | 75 |

## Player preferences
None.

## Hooks
- Event hook `ancienthall` – chance 100.

## Database & files
None.

## Notes
- No daily limit: every time the event fires the player gains favor and grave fights again, so it can be farmed.
