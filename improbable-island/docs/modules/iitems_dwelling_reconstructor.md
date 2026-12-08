# IItems - Emergency Dwelling Reconstructor

`improbable-island/modules/iitems_dwelling_reconstructor.php` · **Category:** Emergency · **Version:** 2010-08-26 · **Author:** Dan Hall
**Requires:** None declared (needs `iitems`, `staminasystem`, `worldmapen`, and the `improbablehousing` toolbox items)
**Source:** lotgd-archivist/Improbable-Island

## Summary
An admin/emergency item effect for rebuilding dwellings: using the `dwelling_reconstructor` item gives huge stamina, building toolboxes, 100 gems and no map encounters. Not meant for normal players.

## What it does
When an item with ID `dwelling_reconstructor` is used:
- gives the IItems `toolbox_decorating`, `toolbox_carpentry` and `toolbox_masonry`;
- adds 10^27 stamina via `addstamina()`;
- sets worldmapen's `encounterchance` to 0;
- adds 100 gems (cigarettes);
- prints a short summary.

## Settings
None.

## Player preferences
None.

## Hooks
- `iitems-use-item` – the effect above.

## Database & files
None.

## Notes
- The header comment names items `iitems_dwelling_reconstructor` and `..._permanent`, but the code checks the ID `dwelling_reconstructor`.
- Clearly a staff tool; giving the item to a regular player hands out 100 gems and effectively unlimited stamina each use (unless the item is set to be destroyed after use).
- The encounter chance stays 0 until something resets it (e.g. `iitems_catcher` resets it to 100 at new day).
