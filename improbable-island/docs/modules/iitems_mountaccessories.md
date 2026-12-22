# Iitems: Mount Accessories

`improbable-island/modules/iitems_mountaccessories.php` · **Category:** Mount Accessories · **Version:** 2010-05-18 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs `iitems`; Improbable Island stable hooks)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Sells IItems that attach to the player's mount (shown in a "Mount" carrier in the inventory) from the stables, and refunds part of their price when the mount changes. The purchase step never charges the player.

## What it does
- **Stables**: players with a mount get "Browse Mount Accessories". The list shows every IItem with `mountaccessory` whose `stablelocation` is the player's location (or "all") and whose `formount` lists the current mount ID (or "all"), with description, weight (if `iitems_weightandmass` is active), and `goldcost`/`gemcost`. A purchase link appears if the player can afford it and does not already own it.
- **Buy**: gives the item with `iitems_give_item()`.
- **Giving**: any item with `mountaccessory` is placed in inventory location "mount".
- **Buying or selling a mount**: accessories whose `formount` does not include the new mount ID are removed and 60% of their gem cost is refunded (gold is not refunded by default).
- Editor help explains `mountaccessory`, `stablelocation`, `formount`, and suggests `useatnewday` for accessories that give daily effects.

## Settings
None.

## Player preferences
None.

## Hooks
- `stables_footer` – browse link.
- `boughtmount`, `soldmount` – strip incompatible accessories with refund.
- `iitems-give-item` – puts accessories in the "mount" carrier.
- `iitems-superuser` – editor help.

## Database & files
- `modules/iitems_mountaccessories/lib/lib.php` – the library actually loaded: `iitems_mountaccessories_get_compatible_accessories`, `..._get_player_accessories`, `..._strip_player_accessories`.
- `modules/iitems_mountaccessories/lib.php` – an older, unused library for a pre-IItems "mountaccessories" module (accessory list in module settings, `give_accessory`, `mountaccessories_takemoney`, `apply_accessory`, `strip_accessories`). It redeclares `iitems_mountaccessories_get_compatible_accessories`, so it must not be included together with `lib/lib.php`.
- Images from `images/iitems/`.

## Notes
- **Free items and gem farming**: the `buy` op gives the accessory without deducting `goldcost` or `gemcost`. Combined with the 60% gem refund on mount change, a player can buy an accessory for nothing, change mounts and collect gems, repeatedly.
- The strip function does not treat `formount = "all"` as compatible, so "all" accessories are always stripped (and refunded) on a mount change.
- The buy op does not check compatibility, location or prior ownership. It only behaves because the browse page offers the right links.
- The intro text is stored under `mountaccessores_starttext` (typo) but output from `mountaccessories_starttext`, so it is blank unless a `stabletext` hook supplies it. The image tag uses an undefined `$central`.
- `stables_footer`, `boughtmount`, `soldmount` and `stabletext` are Improbable Island stable hooks; stock `stables.php` would need edits.
