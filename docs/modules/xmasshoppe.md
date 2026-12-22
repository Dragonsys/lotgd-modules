# Holiday Christmas Gift Shop (timelocked)

`classic-lotgd/xmasshoppe.php` · **Category:** Holidays|Christmas · **Version:** 1.0 · **Author:** JT Traub
**Requires:** stocking 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
The core holiday gift shop, in Shinobi Legends' copy: before Christmas players buy gifts for other players, and from Christmas Day they open their presents at the `stocking` module's fireplace, plus an optional free gift from "Santa". This copy only shows the shop in the village Sunagakure, and it trusts prices sent back in the form.

## Resurrection compatibility
**Not planned for conversion.** I'm not offering holiday modules on Resurrection Enhanced, and this is a Christmas gift shop.

## What it does
- **Village**: from `daysprior` (14) days before `date` (12-25) until the day itself, "Ye Olde Gifte Shoppe" appears in the market section, but only when the player is in **Sunagakure** (hard-coded). From Christmas Day to 2 days after, the village and new-day pages show "Merry Christmas!!!".
- **Shop**: lists the gifts from the gift list with gold/gem prices. Choosing one checks the player can afford it, then asks for a recipient name (fuzzy match; up to 100 matches give a drop-down), then a note and an "anonymous" checkbox. Sending takes the payment, stores the gift and increments `allpresents`.
- **Fireplace** (`stocking` module, up to 30 days before Christmas): shows how many presents carry the player's name (counting the extra gift when `extragift` is on and not yet received). From Christmas Day until 6 days after, "Open A Present" unwraps one at a time, showing the gift, sender (or `extragiver` if anonymous or the sender is gone) and note. Real gifts open first, then the one free gift from a random gift-list entry. Gifts are cosmetic: nothing is added to the player.
- **Gifts Editor** (superuser menu, for accounts with the `canedit` pref): add, edit and delete gift-list entries (name, gold cost, gem cost). Works even while the module is inactive (`admin=true`).
- Changing the `date` setting clears everyone's `gottengift`; it is also cleared at the fireplace when more than 3 days remain.

## Settings
| Setting | Description | Default |
|---|---|---|
| date | When is the holiday? (mm-dd) | 12-25 |
| daysprior | Days before the holiday that you can buy | 14 |
| extragift | Is there an extra gift for everyone? | 1 (yes) |
| extragiver | Who sends the anonymous gifts? | `` `&Santa`0 `` |
| allpresents | How many presents have been bought (view only) | – |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| canedit | Has access to the gifts editor | 0 |
| gottengift | Has the player gotten the extra gift | 0 |

## Hooks
- `fireplace` (from `stocking`) – gift count and "Open A Present".
- `village` – Christmas message and shop link (Sunagakure only).
- `newday` – Christmas message.
- `superuser` – Gifts Editor link for `canedit` users.
- `changesetting` – resets `gottengift` when the date changes.

Calls `xmasshoppe` on shop pages for other modules.

## Database & files
- Creates `xmas_gifts` (giftid, giftfrom, giftto, name, note, anonymous) and `xmas_giftlist` (giftid, name, gold, gems); the gift list is seeded with five gifts (Holiday Fruitcake, Plush Dragon, Comfy Pillow, a magazine subscription, Fancy Quill Pen).
- Uninstall does not drop the tables (the `DROP` queries are commented out).

## Notes
- **Price taken from hidden form fields:** the final `send` step charges `goldcost` and `gemcost` from POST data, not from the gift list. A player can edit them to 0 (free gifts) or to negative numbers, which *adds* gold and gems to their account.
- **SQL injection:** the `send` step inserts the POSTed `recip`, `anonymous`, `gift` and `note` values into the `INSERT` without escaping (the note is even `urldecode`d, so encoded quotes get through). On PHP 5.4+ without magic quotes this is exploitable by any player while the shop is open.
- The gifts editor's `del`/`edit` queries use `giftid` from the URL; access depends on the nav being offered only to `canedit` users, because the run function never checks the pref itself.
- Install uses `each()`, removed in PHP 8, so installing on PHP 8 fails.
- The Sunagakure check is a Shinobi Legends change; edit it (or remove it) for other servers.
- The Christmas date is built as `mm/dd/yyyy` of the current year, so the opening window after Christmas does not carry into January correctly.
