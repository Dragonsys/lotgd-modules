# Scrying Pool

`classic-lotgd/scry.php` · **Category:** Village · **Version:** 1.0 · **Author:** JT Traub
**Requires:** `cities` (checked at install; install fails without it)

## Summary
Lets players pay the Gypsy Seer to view and talk in another village's chat. Only useful on servers running multiple villages.

## Resurrection compatibility
**Not planned for conversion.** Only matters with Cities (`cities`), which is not planned because the Villages module replaces it.

## What it does
- In the Gypsy Seer's tent, adds a "Scrying" nav section with one "Scry <village>" link per known village (from `validlocation` and `scrylocation` hooks), excluding the player's current location.
- Cost is `cost * level` gold. Paying resets the player's talk counter and opens the chosen village's commentary (25 lines) where the player can read and post.
- After `uses` posts, the player is told to pay again (0 = unlimited).
- Not enough gold: the gypsy refuses.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | How much gold does scrying cost per level? (1-50) | 20 |
| uses | How many times can you speak before you must pay again? (0 unlimited, 0-50) | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| talks | Current number of times user has spoken | 0 |

## Hooks
- `gypsy`: shows the scrying offer and village links.
- `commentary`: increments `talks`.

## Database & files
None. Uses core commentary.

## Notes
- The commentary section shown comes from the `area` query parameter of the offered nav and is not re-checked against the village list; core allowed-nav enforcement (full URL match) keeps players to the listed villages.
- The `commentary` hook increments `talks` for any comment the player posts anywhere, not only while scrying (harmless, since paying resets it).
- Parameters are put into URLs with `htmlentities` rather than URL encoding, so village names with special characters may break links.
- Also calls a custom `scrylocation` hook so other modules can add scry targets.
