# Holiday Gift Shop

`classic-lotgd/giftshoppe.php` · **Category:** Village · **Version:** 1.0 · **Author:** JT Traub
**Requires:** stocking 1.0

## Summary
A seasonal shop where players buy gifts for other players, which recipients open under the tree at the `stocking` module's fireplace on the holiday. Optionally everyone gets one free gift from "Santa".

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- **Shop:** "Ye Olde Gifte Shoppe" appears in the market section of the village from `daysprior` days (default 14) before the holiday date (default 12-25) until the day itself. Players pick an item from the gift list (priced in gold and/or gems), enter a recipient name (fuzzy search; a dropdown if 2–100 matches), write a note and choose whether to send anonymously. Payment is taken and the gift is stored.
- **Fireplace (stocking module):** within 30 days of the holiday, shows how many gifts have your name on them (including the free extra gift if enabled and not yet taken). From the holiday day through 2 days after (days-remaining between -2 and 0), an "Open A Present" link appears. Player gifts open first (random order), then the free gift, which is a random item from the gift list from `extragiver` with a fixed holiday note. Opened gifts are deleted.
- More than 3 days before the holiday the `gottengift` flag is cleared so the free gift is available again next year.
- **Editor:** players with the `canedit` pref get "Gifts Editor" in the grotto to add, edit and delete gift list items.

Default gift list: Holiday Fruitcake (50 gold), Plush Dragon (100), Comfy Pillow (150), Subscription to "Dragon Killers Weekly" (200), Fancy Quill Pen (1 gem).

## Settings
| Setting | Description | Default |
|---|---|---|
| date | When is the holiday? (mm-dd) | 12-25 |
| daysprior | Days before the holiday that you can buy | 14 |
| extragift | Is there an extra gift for everyone? | Yes |
| extragiver | Who sends the anonymous gifts | `&Santa`0 |
| allpresents | How many presents have been bought (view only) | (none) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| canedit | Has access to the gifts editor | No |
| gottengift | Has the player gotten the extra gift | No |

## Hooks
- `fireplace` — (from `stocking`) shows gift count and the open link.
- `village` — shop link during the buying window.
- `superuser` — Gifts Editor link for `canedit` users.
- `changesetting` — when the holiday date changes, clears everyone's `gottengift`.

## Database & files
Creates tables `gifts` (giftid, giftfrom, giftto, name, note, anonymous) and `giftlist` (giftid, name, gold, gems); seeds `giftlist` on first install. Both tables are dropped on uninstall.

## Notes
- **Security:** the price is carried in hidden POST fields (`goldcost`, `gemcost`) on the offered buy/send forms, and the `send` step charges whatever is posted without re-reading the gift list. Allowed-nav checks don't cover POST data, so an edited form can buy gifts for free or at a negative price (gaining gold/gems). The gift name and note are also taken from the post.
- **Security:** the `send` INSERT puts posted `recip`, `anonymous`, `gift` and `note` into SQL without explicit escaping or integer casting.
- Hardening: `op=editor` doesn't check `canedit` itself; it relies on the Gifts Editor link being offered only to `canedit` users.
- Text says "until Christmas" regardless of the configured date. Install uses `each()`, removed in PHP 8.
