# Dark Sorceress

`classic-lotgd/darksorceress.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** shadowblack
**Requires:** alignment 1.7 (WebPixie, Lonny Luberts and Chris Vorndran)
**Source:** darksorceress0.zip from dragonprime-reborn.ca

## Summary
A forest event with a "helpless" young sorceress whose reaction depends on the player's choice and alignment. She punishes players who act against their alignment, so most outcomes are bad; only clearly evil players who try to rob her come out ahead. Several outcomes leave curses that last until the next dragon kill.

## What it does
- Forest event, chance 100, for players with at least `mindk` dragon kills (default 0). Without the alignment module, or below `mindk`, it is a harmless flavour text.
- She asks to be taken to the village. Choices and outcomes (evil/good thresholds come from the alignment module's `evilalign`/`goodalign` settings):
  - **Leave her:** 70% chance she strikes: evil lose 20% of current HP; neutral lose 10%; good lose 30–90% and get a permanent **Curse of Weakness** (attack/defence ×0.9).
  - **Help her:** she paralyses the player with a kiss. Evil/neutral: 60% die (lose all gold and 15% / 10% exp); good: 50% die (10% exp). Survivors are left at 1 HP, 0 turns, with a 200-round "Kiss" debuff (×0.85). Dying sets a flag that applies the same 200-round debuff at the next new day.
  - **Rob her** (uses `aladj` to test how close the player is to the next alignment band):
    - Good: dies (15% exp if near neutral, otherwise 20%), all gold lost.
    - Neutral leaning evil: lose 55% HP but get a 50-round +5% attack/defence buff.
    - Neutral leaning good: 200-round "Mist Curse" (attack ×0.5, enemy defence ×2).
    - Plain neutral: lose 10% exp or 70% HP.
    - Evil near neutral: choose **a kiss** (50% die losing 5% exp and gold, otherwise 1 HP, 0 turns and the 200-round Kiss debuff) or **a gift** (a permanent **Cursed Necklace**, attack/defence ×0.95, −1 HP each new day).
    - Deeply evil: a 200-round "Dark Sorceress' Gift" buff (+15% attack/defence).
- Curse of Weakness and Cursed Necklace are re-applied every new day and removed at the next dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | Event available after this many dragon kills | 0 |
| aladj | Alignment offset used to check how close the player is to the next alignment band (does not change alignment) | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| kiss | Received the sorceress' kiss (debuff applied next new day) | 0 |
| cn | Has the Cursed Necklace | 0 |
| cw | Under the Curse of Weakness | 0 |

## Hooks
- `newday` – applies the Kiss debuff once, re-applies necklace (−1 HP) and weakness curses.
- `dragonkilltext` – removes the necklace and weakness curse.
- Event hook `forest` – chance 100.

## Database & files
None. Includes `modules/alignment/func.php` for `get_align()`.

## Notes
- The file uses old Mac line endings (CR only). PHP parses it, but most tools show it as one line, and editors may convert it.
- No daily limit on the event at chance 100; with mostly negative outcomes, consider lowering its chance in the event settings.
- Choosing "help" — normally the "good" action — is punished for every alignment.
