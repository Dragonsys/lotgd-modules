# The Dark Alley

`classic-lotgd/darkalley.php` · **Category:** Village · **Version:** 1.2 · **Author:** Spider
**Requires:** None
**Source:** darkalley.zip from dragonprime-reborn.ca

## Summary
Adds a "Dark Alley" location off the village with its own chat area and its own random-event slot (`darkalley`). It is a framework location: other modules add the "shady houses" and special events.

## Resurrection compatibility
**Not planned for conversion.** The alley's only converted user was Eva's House, which repeats the Gypsy Tent, and the other alley shops are small, so the location has little to hold. `orchard`, the other alley module, becomes a Quest Hall quest instead (#334). I removed the converted copy.

## What it does
- A "Dark Alley" link appears in the Tavern Street section of the village set in `alleyloc`.
- The alley page shows a description, a chat area ("You hear a muttering in the shadows", section `alley`, 25 lines) and a return-to-village link.
- On plain visits (not paging/posting chat), there is a `specialchance`% chance (default 15) of a random event from modules registered with event hook `darkalley`.
- Other modules can add links under the "Shady Houses" and "Other" headings through the `darkalley` hook.
- The alley chat is added to the commentary moderation list as "Dark Alley".

## Settings
| Setting | Description | Default |
|---|---|---|
| specialchance | Chance for something special in the alley (%) | 15 |
| alleyloc | City the alley is in | villagename |

## Player preferences
None.

## Hooks
- `village` – Dark Alley link.
- `changesetting` – follows a renamed capital.
- `moderate` – registers the `alley` chat section for moderation.

Provides: the `darkalley` module hook (for nav links) and the `darkalley` event type.

## Database & files
None of its own; uses the core commentary table (section `alley`).

## Notes
- Several modules in this collection depend on it (anything that hooks `darkalley`).
