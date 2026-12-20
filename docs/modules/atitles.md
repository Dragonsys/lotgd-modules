# Alternate Titles

`classic-lotgd/atitles.php` · **Category:** General · **Version:** 0.3 · **Author:** Daniel Kalchev
**Requires:** None declared; alignment-based titles need the `alignment` module
**Source:** atitles0.zip from dragonprime-reborn.ca

## Summary
Lets admins define dragon-kill titles (and in theory shop weapons and armour) that depend on the player's alignment and race. Comes with three grotto editors. The weapon part does not work and the armour part ignores alignment and race.

## Resurrection compatibility
**Not planned for conversion.** The weapon part does not work and the armor part ignores its conditions.

## What it does
- **Grotto** (needs `SU_EDIT_USERS` to see the navs): Alternate Titles Editor, Alternate Weapon Editor, Alternate Armor Editor.
  - **Titles editor** (`SU_EDIT_USERS`): list/add/edit/delete titles with DK rank, alignment (Evil/Neutral/Good), race, male and female title. "Reset Users Titles" recalculates every account's title and name.
  - **Weapon / Armor editors** (`SU_EDIT_EQUIPMENT`): per-DK-level lists like the core editors, with alignment and race fields; cost is taken from the standard price table by damage/defense.
- **Dragon kill**: the player's new title is picked from the table: highest DK rank at or below theirs, preferring rows matching their race and alignment (evil/good thresholds come from the alignment module's settings); several titles at the same rank are picked at random. Falls back to the core title.
- **Character creation**: with the core edit in the readme, new characters get a 0-DK alternate title.
- **Armour shop**: each armour is replaced by an alternate armour with the same defense at the highest defined level not above the player's DK count, if one exists.
- **Install step** (from `modules/atitles/README_atitles.txt`): edit core `create.php` (around line 169) to route the starting title through a `change-dk-title` hook, replacing `$title = get_dk_title(0, $sex);` with the hook-based block shown in the readme.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: editor navs.
- `dragonkilltext`: assigns the alternate title.
- `change-dk-title`: title for new characters (needs the core edit).
- `modify-armor`: swaps armour shop entries.
- `modify-weapon` is handled in the code but never registered.

## Database & files
- Creates `atitles` (dk, align, race, male, female), `aweapons` and `aarmor` (name, value, damage/defense, level, align, race). All three are dropped on uninstall.
- Helpers: `modules/atitles/atitles_func.php` (title selection), `titleedit.php`, `weaponeditor.php`, `armoreditor.php`.

## Notes
- `atitles.php` uses the short open tag `<?`; on servers with `short_open_tag` off it will not load.
- `atitles_install()` does not `return true`.
- Weapons never apply: the `modify-weapon` hook is not registered, and its query filters on a `defense` column that `aweapons` does not have.
- The `modify-armor` query ignores alignment and race, so alternate armour is given to everyone at that DK level.
- `valid_dk_atitle()` overwrites `$race` with an empty string, so the reset tool treats race titles as invalid; the female fallback title uses `SEX_MALE`.
- Editors put POST values into SQL unescaped (admin-only; quotes in a title break the query).
