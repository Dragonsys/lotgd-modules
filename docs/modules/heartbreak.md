# The Ghost of Valentine

`classic-lotgd/heartbreak.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Valentine-themed village event: a little girl sings about stolen hearts and the player can give her a gold piece, beat her up, or ignore her. Outcomes range from small buffs and poems to robbery, charm loss and sudden death.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
Random village event (weight 100 in every village; the location check is overridden in the code).
- **Treat (1 gold)** – only offered if the player has gold. Alignment +3, then one of six outcomes:
  - Grateful: buff +3% attack, 60 rounds, survives new day.
  - Ghost of Valentine: **the player dies** (HP 0, sent to the shades, news entry). 1 in 6 chance.
  - Extra verse (no effect).
  - Extra verse plus "Heart Steal": +9% attack, 30 rounds, survives new day.
  - A random poem from `modules/heartbreak/` plus "Heart Steel": +10% defence, 30 rounds, survives new day.
  - She gives you a small stone (no effect).
- **Whack her** – one of five (1–5):
  - 5: alignment -2, demeanor -1, -2 charm if charm > 1.
  - 4: alignment -1, demeanor -1, "Valentine Puke" buff (-10% defence, 60 rounds, survives new day).
  - 3: alignment -1, demeanor +1; paralysed and robbed of `e_rand(200, level×50)` gold and `ceil((level+1)/3)` gems (or all of them if less).
  - 1–2: alignment -3, demeanor +1, -1 charm.
- **Ignore her** – nothing happens.

## Settings
| Setting | Description | Default |
|---|---|---|
| heartbreakloc | Where the event appears (currently ignored) | game's default village name |

## Player preferences
None.

## Hooks
- `changesetting` – follows a rename of the village.
- Event hook `village` – via `heartbreak_test()`, always 100.

## Database & files
No tables. Poems are read at run time from every file in `modules/heartbreak/` (five "Black ball in the desert" text files are included); if the folder is empty a short default verse is used.

## Notes
- If the `alignment` module is active it includes `modules/alignment/func.php` and calls `align()` and `demeanor()`. `demeanor()` only exists in the Shinobi Legends alignment version; the repo's `alignment/func.php` (alignment 1.82) has no `demeanor()`, so with that version active the event fails with a fatal error. Use the SL `alignment/func.php` or disable alignment.
- `heartbreak_test()` sets `$canappear=1` unconditionally, so `heartbreakloc` has no effect.
- The poem reader takes any file in the folder, so do not put other files (e.g. a readme) there. Several `debug()` calls print the poem selection to admins.
- The "treat" path kills the player 1 time in 6 with no warning, which is harsh for the friendly choice.
