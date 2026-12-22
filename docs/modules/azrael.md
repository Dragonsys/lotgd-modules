# Azrael the Spook

`classic-lotgd/azrael.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None

## Summary
A Halloween-style "trick or treat" village encounter with a child in a sheet. Small buffs, charm losses or a minor robbery depending on the player's choice.

## Resurrection compatibility
**Not planned for conversion.** It is a Halloween encounter, and I'm not offering holiday or seasonal modules on Resurrection Enhanced.

## What it does
Random village event, only in the village set by `azraelloc` (default the capital); there its event weight is 100, elsewhere 0. It is not limited to a season. The player chooses:
- **Treat** (only if carrying gold) – pay 1 gold; gain "Feelgood Vibes": attack x1.03 for 60 rounds, survives new day.
- **Trick** – roll 1–5:
  - 1 (20%): doused in stench – lose 2 charm (only if charm > 1); gain "Trickery Stench": defence x1.03 for 60 rounds, survives new day.
  - 2 (20%): paralysed and robbed – loses level x 3 gold (or all gold) and ceil((level+1)/5) gems (or all gems).
  - 3–5 (60%): "BOO!" – lose 1 charm.
- **Ignore** – tripped by the child: lose 1 charm and 20% of current hitpoints (if above 1).

If the event village is the Ghost Town (`ghosttown` module's village name), an extra line of flavour text appears.

## Settings
| Setting | Description | Default |
|---|---|---|
| azraelloc | Village where Azrael appears | game's village name (capital) |

## Player preferences
None.

## Hooks
- `changesetting` – follows the capital if the village is renamed.
- Event hook `village` – chance 100 in the configured village, 0 elsewhere.

## Database & files
None.

## Notes
- Both buffs share the `azrael` buff slot.
- The ignore outcome multiplies hitpoints by 0.8 without rounding.
