# Weapon and Armor Editor addon

`classic-lotgd/weaparmoraddon.php` · **Category:** Administrative · **Version:** .9 · **Author:** Qwyxzl
**Requires:** None
**Source:** weaparmoraddon.zip from dragonprime-reborn.ca

## Summary
Adds bulk "range" editing to the core weapon and armour editors, so an admin can create or rename the 15 items of a tier for many dragon-kill levels at once.

## Resurrection compatibility
**Not planned for conversion.** It adds range editing to the core weapon and armor editors, and a typo in its weapon editor hook would be a fatal error on PHP 8, so it is left out.

## What it does
- In the Armor Editor and Weapon Editor footers it adds "Range Editing" navs: **Add a Range** and **Edit a Range**.
- **Add a Range**: starts at the first unused dragon-kill level (current MAX(level)+1). The admin enters an ending level and up to 15 item names. For every level in the range, one row per non-empty name is inserted with defense/damage 1–15 and the standard prices (48, 225, 585 … 10350 gold).
- **Edit a Range**: the admin enters begin and end levels and names. Existing rows in that range with matching defense/damage are renamed; levels beyond the current maximum are filled in with new rows.
- Each executed SQL statement is echoed to the page.

## Settings
None.

## Player preferences
None.

## Hooks
- `footer-armoreditor`: Range Editing navs for armour.
- `footer-weaponeditor`: Range Editing navs for weapons.

## Database & files
Writes to the core `armor` and `weapons` tables.

## Notes
- The item names from the form are inserted into SQL unescaped, so a name containing a quote breaks the query (and is injectable on PHP 5.4+). Only staff who can open the equipment editors are offered the links; the run page itself has no superuser check and relies on forced navigation.
- `bereak;` (typo for `break;`) in the weapon editor hook is an undefined-constant statement: a warning on PHP 7 and a fatal Error on PHP 8, which would break the weapon editor page.
- `else if($op = "edit")` is an assignment, so any op other than "add" is treated as edit (harmless in practice).
