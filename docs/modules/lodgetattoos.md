# Lodge Tattoos

`classic-lotgd/lodgetattoos.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** JT Traub
**Requires:** petra 1.3
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
Sells three extra tattoo designs in the Hunter's Lodge for donation points. Once bought, Petra the tattoo artist can ink them, and each finished tattoo gives a small permanent bonus. Note that the Purple Dragon gold bonus is miscalculated and is far larger than the setting says.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one. It builds on the tattoos from Petra's parlour, and Petra is not planned either.

## What it does
- **Lodge:** navs for each design not yet bought, "Purple Dragon Tattoo (N points)", "$100 Bill Tattoo (N points)", "Mystical Pentacle Tattoo (N points)". J. C. Petersen shows the sketch, checks the player has enough unspent donation points, and asks Yes/No. Yes spends the points and unlocks the design.
- **Petra's parlour:** unlocked designs appear in her list of available tattoos (`petraavail`). Petra charges her normal fee to ink them.
- **Effects of the finished tattoos** (read from Petra's `tatname` pref):
  - **Purple dragon** – extra gold from forest creatures. Intended `pdraggold`% (default 5%), but see Notes.
  - **$100 bill** – +`billgems` percentage points of gem-find chance (default 4), and each new day the permanent buff "Generosity" (`defmod` of 1 + 1/defense, i.e. about +1 defense, also in PvP and training).
  - **Mystic pentacle** – keeps `pentpct`% (default 50%) of favor (deathpower) across a dragon kill.
- Coloured tattoo names for bios via `petracolor`.

## Settings
| Setting | Description | Default |
|---|---|---|
| pdragcost | Donation cost for the Purple Dragon tattoo | 1000 |
| billcost | Donation cost for the $100 bill tattoo | 2500 |
| pentcost | Donation cost for the pentacle tattoo | 3000 |
| billgems | Additional chance to find gems with the bill tattoo (1–100) | 4 |
| pdraggold | Percent extra gold from the dragon tattoo (1–100) | 5 |
| pentpct | Percent of favor the pentacle keeps across DK (1–100) | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| boughtpdrag | Has bought the purple dragon design | No |
| boughtbill | Has bought the $100 bill design | No |
| boughtpent | Has bought the pentacle design | No |

## Hooks
- `lodge` – purchase navs.
- `pointsdesc` – registered, but the handler is spelled `pointsdescr`, so the point-cost descriptions never show.
- `petraavail` – adds the bought designs to Petra's list (uses `petra_addnav()`).
- `petraadded` – does nothing.
- `petradescr` – sets empty descriptions (placeholders).
- `petracolor` – coloured names.
- `petrareadablename` – readable names; Petra in this repo never fires this hook.
- `alter-gemchance` – bill bonus.
- `creatureencounter` – dragon gold bonus.
- `newday` – Generosity buff.
- `dk-preserve` – pentacle favor retention.

## Database & files
No tables. Reads and normalises Petra's `tatname` pref (serialized array).

## Notes
- **Bug:** the dragon gold bonus is `(100 - pdraggold) / 100` of the creature's gold, so the default gives +95% gold, not +5%.
- The repo's `petra.php` (version 1.31) provides `petra_addnav()` and the `petraavail`, `petraadded`, `petradescr` and `petracolor` hooks this module uses.
- The Yes step does not re-check points or whether the design was already bought; it relies on the nav flow from the purchase page.
