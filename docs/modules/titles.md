# Tytuly

`classic-lotgd/titles.php` · **Category:** Ciuf · **Version:** 0.1.0 · **Author:** Ciuf
**Requires:** None
**Source:** lotgd-archivist/smok (modules)

## Summary
An unfinished Polish module for admin-awarded custom titles ("Tytuły"): admins give players named titles with a reason, the titles appear on the bio page, and players can pick one as their name prefix. Adding and removing titles call functions that do not exist, so it does not work.

## Resurrection compatibility
**Not planned for conversion.** An unfinished Polish module.

## What it does
- **Bio page**: "Tytuly:" followed by the player's titles; hovering a title shows its reason. Megausers also see [x] (remove) and [e] (edit) links next to each title, and a "Dodaj tytul" (add title) nav under "Ciuf Titles".
- **Add** (megauser): a form with title name and reason; submitting calls `add_title()`.
- **Edit** (megauser): change a title's name and/or reason; saved to the player's `titles` pref.
- **Remove** (megauser): calls `rm_title()`.
- **Choose title** (player, `runmodule.php?module=titles`): lists the player's titles with "Ustaw" (set) buttons; setting one writes it to `ctitle` and rebuilds the player's name.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| titles | Titles earned by the player (serialized array title => reason) | (empty) |

## Hooks
- `bioinfo` – title list and megauser edit/remove links.
- `bioend` – megauser "add title" nav.

## Database & files
Updates `accounts.ctitle`. Includes core `lib/titles.php`.

## Notes
- `add_title()` and `rm_title()` are not defined in core `lib/titles.php` or anywhere in this repo, so adding and removing titles fatal. Only editing existing titles works.
- No nav anywhere links players to the title chooser page, so players cannot reach it.
- The chosen title is put into the `ctitle` UPDATE unescaped; a title containing an apostrophe breaks the query. Titles come from admins, not players.
- The player's name is rebuilt by string-replacing the old `ctitle` in `name`, which breaks if the title text also appears in the name. Core `change_player_ctitle()` is not used.
- Titles and reasons are written into HTML attributes unescaped (admin-entered text).
- Calls `require_once("common.php")` at the top of the module file.
