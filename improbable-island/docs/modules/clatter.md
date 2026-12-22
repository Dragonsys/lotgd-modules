# Clatter

`improbable-island/modules/clatter.php` · **Category:** Req Gambling · **Version:** 2009-11-17 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A pachinko-style gambling machine in the inn. Each play costs 20 gold ("Requisition") for one token, which can trigger chains of bonus coins; each coin landing in the centre pays back 20 gold. It is a text version; the images it expects are not included here.

## What it does
- **Inn:** the first time, the player sees the machine and an "Ask about the funny-looking machine" nav that tells the barkeep's story (with an image). After that, "Play Clatter" appears in the inn.
- **Play** (only offered with at least 20 gold): 20 gold is taken and one coin drops through 7 rows of pins, moving left or right at random (positions 1–13, start 6 or 8).
  - Row 3, positions 3 or 11 (top targets): first hit lights the lamp; next hit adds 1 bonus coin.
  - Row 5, position 7 (centre target): first hit lights it; next hit adds 3 bonus coins.
  - Row 7, positions 1 or 13 (side channels): first hit lights them; next hit adds 2 bonus coins.
  - Each coin ending in position 7 pays 20 gold.
- Lit lamps are kept per player between plays (`lit` pref), so later plays benefit from lamps lit earlier.
- Totals of coins played and won are kept as module settings.
- No daily limit.

## Settings
| Setting | Description | Default |
|---|---|---|
| played | Total coins played | 0 |
| won | Total coins won | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| lit | Player's lights array | array() |
| virgin | Player is new to Clatter | 1 |

## Hooks
- `inn` – introduction nav or "Play Clatter".

## Database & files
- Expects images in the game root that are not in this repo: `images/clatter/clatterboard.jpg` and `images/clatter/<row>-<position>-<lit>.jpg` for every board state.
- `modules/clatter/clatterflash.swf` is the Flash animation used by the separate `clatterflash` module, not by this one.

## Notes
- Runs on stock core apart from the missing images; "Requisition" is just Improbable Island's name for gold.
- The `played` setting counts plays (initial tokens), while `won` counts every winning coin, including bonus coins.
- The Flash-version link in the play menu is commented out.
