# Jeweler

`classic-lotgd/jeweler.php` · **Category:** Village · **Version:** 1.11 · **Author:** Shannon Brown
**Requires:** None

## Summary
"Oliver's Jewelry", a village shop selling five pieces of jewelry for gems, with sell-back at a reduced price. Jewelry is cosmetic (shown in the bio) but is used by `jewelmonster`.

## Resurrection compatibility
**Not planned for conversion.** I chose not to convert the jewelry shop.

## What it does
"Oliver's Jewelry" appears in the market section of the configured village. The player can examine and buy any piece they don't own (one of each), or sell back owned pieces for `sellpercent`% (50%) of the price, rounded.

| Item | Default price (gems) |
|---|---|
| Choker | 300 |
| Amulet | 200 |
| Necklace | 100 |
| Bracelet | 50 |
| Ring | 10 |

Owned jewelry is listed in the player's bio.

## Settings
| Setting | Description | Default |
|---|---|---|
| choker | Price of the jeweled choker | 300 |
| amulet | Price of the jeweled amulet | 200 |
| necklace | Price of the jeweled necklace | 100 |
| bracelet | Price of the jeweled bracelet | 50 |
| ring | Price of the jeweled ring | 10 |
| sellpercent | Sellback value percentage | 50 |
| jewelerloc | Where the jeweler appears | main village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| chokerheld | Owns a jeweled choker | No |
| amuletheld | Owns a jeweled amulet | No |
| necklaceheld | Owns a jeweled necklace | No |
| braceletheld | Owns a jeweled bracelet | No |
| ringheld | Owns a jeweled ring | No |
| totalheld | Items held in total | 0 |

## Hooks
- `changesetting` — follows a village rename.
- `village` — shop link.
- `biostat` — lists owned jewelry in the bio.

## Database & files
None.

## Notes
- Hardening: `op=buy` and `op=confirm` don't check gems or ownership again, and `type` isn't validated against the item list. They trust the nav links, which offer a purchase only when the player can afford it and doesn't own the piece, and a sale or confirmation only for pieces the player owns.
- Uses `each()`, removed in PHP 8.
