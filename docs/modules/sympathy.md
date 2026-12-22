# Sympathy Buy

`classic-lotgd/sympathy.php` · **Category:** Village · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A joke shop in the Shinobi Legends village Konohagakure where a shopkeeper sells the player "sympathy" once a day for gold, with a small chance of a gem or a charm point.

## Resurrection compatibility
**Not planned for conversion.** A joke shop.

## What it does
- Adds "<name>'s Sympathy Shop" to the market section of the village nav, only in the village named **Konohagakure**.
- The shop costs 10 × level gold, once per real calendar day. Without enough gold the option is shown greyed out; if already used today she asks you to come back tomorrow.
- Buying: the gold is taken, a random pity line is shown, then a 1-in-50 chance of finding a gem and a separate 1-in-50 chance of +1 charm; otherwise nothing.
- If the `addimages` module is active and the player has images turned on, a kitten picture is shown (`kitty.gif`, `kitty_sad.gif`).

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the female owner | Kitty |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hadsympathy | Date (Y-m-d) of the last purchase | – |

## Hooks
- `village-Konohagakure` – adds the shop link to the market nav (priority 50).

## Database & files
- Images `modules/sympathy/kitty.gif` and `modules/sympathy/kitty_sad.gif`, shown through `modules/addimages/addimages_func.php` (helper from Shinobi Legends; needs the `addimages` module to display anything).

## Notes
- The hook name is tied to a village called Konohagakure; on other servers the shop never appears unless the hook is changed.
- The once-a-day limit uses the real date, not the game day.
- The buy step never looks at gold or the daily limit again; it counts on the link being offered only when buying is allowed.
