# Toad Temple

`classic-lotgd/toadtemple.php` · **Category:** Village · **Version:** 1.0 · **Author:** Minato
**Requires:** None
**Source:** toadtemple.rar from dragonprime-reborn.ca

## Summary
A Naruto-themed temple in one village where players can buy a strong combat buff with gold or gems, trade forest fights for an even stronger "Sage Mode" buff, chat, and get a random fortune.

## Resurrection compatibility
**Not planned for conversion.** I'm not planning to convert this Naruto-themed temple.

## What it does
- Adds **The Temple of Toads** under Village Gates in the village set by `toadtemplelocation` (default the capital).
- **Explore the Toad Temple** opens the main hall with a commentary area (section "Temple of Toads") and these options:
  - **Gold offering** (`goldoffering`, default 50,000 gold) or **Gem offering** (`gemoffering`, default 50 gems): "Toad Blessing" buff for 25 rounds, attack and defense ×1.5, regenerates 5 HP per round. News line.
  - **Meditate Under the Statue**: costs `meditationturns` forest fights (default 10) for "Sage Mode", 50 rounds of attack and defense ×2.0 and 10 HP regen per round. Two news lines.
  - **Speak to the Old Toad**: one of 16 flavour fortunes, posted to the news.
- **Desecrate the Toad Temple** cuts current HP to 10% and posts a news line.
- No daily limits; offerings and meditation can be repeated as long as the player can pay.

## Settings
| Setting | Description | Default |
|---|---|---|
| toadtemplelocation | Where the Toad Temple appears | capital village name |
| gemoffering | Price of the gem offering | 50 |
| goldoffering | Price of the gold offering | 50000 |
| meditationturns | Turns it costs to meditate | 10 |

## Player preferences
None.

## Hooks
- `village` – temple link and description line in the chosen village.

## Database & files
None (commentary section "Temple of Toads").

## Notes
- The `changesetting` handler (keeps the location in step when the capital is renamed) exists but the hook is never registered.
- Offerings require strictly more than the price; a player with exactly the price sees neither the "not enough" message nor the offering.
- After meditating, a player left with fewer turns than the cost also sees the "not enough energy" message.
- The buffs are very strong for their cost, and Sage Mode can be bought repeatedly; consider the balance before enabling.
