# Marriage Flirt Items

`classic-lotgd/marriageitems.php` · **Category:** Marriage · **Version:** 5.0 · **Author:** CortalUX, overhaul: Oliver Brendel, Expanded by DaveS
**Requires:** marriage 5.03 ("Marriage Expanded" by CortalUX, Oliver Brendel, expanded by DaveS)
**Source:** marriageexp.zip from dragonprime-reborn.ca

## Summary
Adds up to ten admin-configurable flirt items or actions (gifts, serenades, punches, and so on) to the Loveshack of DaveS's "Marriage Expanded" module. It cannot be installed alongside the CortalUX marriage 3.2 in this repo, because it requires marriage 5.03.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one. It only plugs into a marriage module, and the marriage modules are not planned either.

## What it does
- For each slot 1–10 with a non-empty name, adds a nav under "Flirt Actions" in the Loveshack: "Buy <name>" for items that cost gold, or just "<name>" for actions and free items. The marriage module handles the gold charge and flirt points; this module supplies the cost, the point change (can be negative), the mail title/text sent to the target and the text shown to the player, worded according to whether it is an item or action, free or paid, and positive, negative or zero points.
- Skipped for players whose `marriage` prefs `user_option` or `supernoflirt` are set.
- On the `marriage-pointvalue` hook it prints table rows listing each item, its points and its cost (shown on the expanded marriage's info page).
- Defaults: Chocolate (item, 160 gold, +15), Serenade (action, 350, +7), Hire a Trained Monkey (action, 500, +6), Blow a Kiss (free, +1), Shake Hands (free, 0), Pencil (item, 3, 0), Smelly Sock (item, 1, −1), Flaming Pile of Excrement (item, 10, −10), Punch (free, −15), Spew Vitrious Hatred (free, −30).
- The readme says to uninstall the old `abigail` module and install the abigail copy shipped with Marriage Expanded.

## Settings
Each of slots 1–10 has the same five settings (`N` = slot number):

| Setting | Description | Default |
|---|---|---|
| nameN | Name of the item/action (blank = slot unused) | see list above |
| typeN | Item (0) or Action (1) | per slot |
| cost-itemN | Gold the item costs | per slot |
| points-itemN | Flirt points it changes (0 = none; may be negative) | per slot |
| shortcutN | Show in the JavaScript shortcut at flirt selection | 1 |

## Player preferences
None.

## Hooks
- `marriage-items` – registers the configured items/actions with the Loveshack.
- `marriage-pointvalue` – outputs a price/points table row per item.

## Database & files
- No tables. `marriageitems_run()` is empty.
- `modules/marriageitems/marriage/` – the Marriage Expanded module's page and function files from the same archive (loveshack.php, proposal.php, superuser.php, etc.), plus `modules/marriageitems/Readme.txt`. Install material only; the main `marriage.php` 5.03 is not in this folder.

## Notes
- Requires marriage 5.03; the repo's `modules/marriage.php` is 3.2 and has no `marriage-items` hook, so this module will not install or work with it.
- The item key is the lower-cased, color-stripped name; two names that reduce to the same key collide. Names are output raw in the pointvalue table (admin-set, so low risk).
- Sets `override_forced_nav` though it has no pages.
