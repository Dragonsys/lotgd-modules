# Additional Tattoos

`classic-lotgd/additionaltattoos.php` · **Category:** Village · **Version:** 0.1 · **Author:** dying
**Requires:** petra 1.3

## Summary
Adds three extra designs to Petra's tattoo parlor that unlock based on player achievements. Only useful if the `petra` module is installed.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one. It builds on the tattoos from Petra's parlour, and Petra is not planned either.

## What it does
Adds options to Petra's tattoo list when conditions are met:
- **Phoenix** – available once the player has at least `reqphoenix` resurrections (default 25).
- **Dragon** – available once the player has at least `reqdragon` dragon kills (default 5).
- **Dragonfire** – available only to players who already have the Dragon tattoo and whose current "buzz" buff is named `buffname` (default "Dragon's Breath", compared with color codes stripped).

When a player owns both Dragon and Dragonfire, they are merged into a single "fire breathing dragon" tattoo with a value of 3 (a set bonus); the two originals are kept as hidden so they do not reappear for sale. The module also supplies coloured names for the phoenix, dragon and fire breathing dragon tattoos.

## Settings
| Setting | Description | Default |
|---|---|---|
| reqphoenix | Resurrections needed for the phoenix tattoo (0–50) | 25 |
| reqdragon | Dragon kills needed for the dragon tattoo (0–50) | 5 |
| buffname | Name of the buff required for the dragonfire tattoo | Dragon's Breath |

## Player preferences
None.

## Hooks
- `petraavail` – adds Phoenix/Dragon/Dragonfire buy options when requirements are met.
- `petraadded` – combines Dragon + Dragonfire into the fire breathing dragon set.
- `petradescr` – sets descriptions (all are empty placeholders).
- `petracolor` – supplies coloured tattoo names.

## Database & files
None.

## Notes
- The description hook sets empty strings for all three tattoos (placeholder comments only), so no descriptions are shown.
- `petracolor` has no entry for "dragonfire" on its own.
- The `buffname` default "Dragon's Breath" must match a buzz buff from another module (the setting description calls it the "firebreating" tattoo).
