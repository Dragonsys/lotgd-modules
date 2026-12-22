# Der Torshop

`classic-lotgd/torshop.php` · **Category:** Stadttor · **Version:** 1.4 · **Author:** Apollon und BansheeElhayn
**Requires:** stadttor 1.7 (by Apollon und BansheeElhayn)
**Source:** stadttor-pack.zip from dragonprime-reborn.ca

## Summary
A German-language potion shop at the town gate (`stadttor`) selling multi-day combat buffs and extra forest fights for gold.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one. It is an add-on for the Stadttor pack, which is not planned either.

## What it does
- Adds **Torshop** under "Läden" (shops) at the town gate, plus a line in the gate description naming the trader (`name`, default Luzius).
- Buff potions, each costing (dragon age + 10) × `cost` gold (default 500, so 5,000 gold at dragon age 0):
  - **Apollons Segen**: attack ×1.1, enemy defense ×0.95.
  - **Athenes Schild**: defense ×1.1, enemy attack ×0.95.
  - **Morpheus Schlafhauch**: defense ×1.1, enemy attack and defense ×0.9.
  - Each buff lasts 50 rounds per day and is reapplied on each new day for the configured number of days (`apollon`, `athene`, `morpheus`, default 3: the purchase day plus two more).
  - At most two buff purchases per day.
- **Herkules Stärketrunk** (strength draught): +1 forest fight for 4,500 gold, +2 for 9,000, +3 for 12,500 (fixed prices).
- Confirmation page before each purchase; not enough gold is refused.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Name of the trader | Luzius |
| cost | Gold multiplier for the divine buffs (× (dragon age + 10)) | 500 |
| apollon | Days Apollon's blessing lasts | 3 |
| athene | Days Athene's shield lasts | 3 |
| morpheus | Days Morpheus' sleep breath lasts | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hatgekauft | Purchases today | 0 |
| wirkung | Days left of Apollon's blessing | 0 |
| wirkung1 | Days left of Athene's shield | 0 |
| wirkung2 | Days left of Morpheus' breath | 0 |
| apokauf | Still has Apollon's blessing | 0 |
| athkauf | Still has Athene's shield | 0 |
| morkauf | Still has Morpheus' breath | 0 |

## Hooks
- `newday` – counts down and reapplies the buffs, resets the daily purchase count.
- `stadttor` – shop link at the town gate.
- `stadttor_beschreibung` – description line at the gate.

## Database & files
None.

## Notes
- The forest-fight potions do not count toward the two-purchases limit, so players can buy unlimited extra forest fights for gold.
- Price, duration and pref name are passed in the query string of the confirm link (`xk`, `xd`, `xs`, `xds`, `xt`) and trusted on purchase; forced navigation prevents tampering, but the server does not recompute them.
- The unused setting lookup `get_module_setting("hatgekauft")` (it is a pref) has no effect.
- Text is German only; source file is Latin-1 encoded.
