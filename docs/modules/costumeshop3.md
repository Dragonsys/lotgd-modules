# Costume Shop No. 3

`classic-lotgd/costumeshop3.php` · **Category:** Village · **Version:** 1.4 · **Author:** Booger (modified by Oliver Brendel from the original costumeshop.php as a third shop)
**Requires:** None declared (in practice needs the original `costumeshop` module, see Notes)
**Source:** morecostumeshops%28booger%29.zip from dragonprime-reborn.ca

## Summary
A copy of Booger's costume shop ("Haunter's Lodge" / Count Nesretep) that can be placed in another village. Players rent a costume that replaces their custom title, weapon name and armor name for a few game days. It is identical to `costumeshop2` apart from the module name.

## Resurrection compatibility
**Not planned for conversion.** This copy of `costumeshop` only adds a third village placement and is identical to `costumeshop2`.

## What it does
- When `open` is on, a "Haunter's Lodge" link (or "Costume Shop" when `christmastxt` is on) appears in the Market Street section of the village set in `shoploc`, with a line in the village description.
- Inside, the player sees up to five costumes (settings `costume1`–`costume5`); if all are blank a Clown costume (Cream Pie / Clown Nose) is offered. Players with any donation also see the `lodgecostume` if set.
- Every costume costs `cost` × player level gold (default 10 per level). Renting:
  - Sets the player's custom title (`ctitle`) to the costume name and renames the character accordingly.
  - Renames the weapon and armor to the costume's items (keeping any " +1"/" -1" suffix). Stats are not changed; only the names.
  - Sets the rental counter to `rentaltime` days (default 2).
- A player who already has a costume, or cannot afford one, just browses and leaves.
- On a dragon kill: if `keepdk` is on the costume equipment names are re-applied and the counter gets +1; otherwise a costume with 2+ days left is returned (title, weapon and armor restored).
- Admins can costume or un-costume a player from the user editor prefs (set days left to 0 to remove).
- Christmas mode (`christmastxt`) swaps in Santa-themed shop text.
- The install archive includes `modules/costumeshop2/translations.sql`, German translations for the `module-costumeshop2` schema (optional).

## Settings
| Setting | Description | Default |
|---|---|---|
| open | Is the shop open (close it here rather than deactivating, so players are not stuck in costumes) | 0 |
| shoploc | Where the costume shop appears | villagename |
| rentaltime | How many game days the player can keep the costume | 2 |
| keepdk | Player keeps the costume after a dragon kill | 0 |
| cost | Gold per player level to rent a costume | 10 |
| christmastxt | Christmas decorations for the shop | 0 |
| costume1 / weapon1 / armor1 | First costume (max 25 chars) and its weapon/armor | Ghost / Ball and Chain / Sheet |
| costume2 / weapon2 / armor2 | Second costume | Pirate / Pirate's Cutlass / Eyepatch |
| costume3 / weapon3 / armor3 | Third costume | Skeleton / Skeletal Sword / Skeletal Helmet |
| costume4 / weapon4 / armor4 | Fourth costume | Vampire / Fangs / Cape |
| costume5 / weapon5 / armor5 | Fifth costume | Zombie / Filthy Hands / Ragged Clothes |
| lodgecostume / lodgeweapon / lodgearmor | Special costume for donators and its weapon/armor | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| rentleft | Days left until returning the costume (0 removes it) | 0 |
| newtitle | Which costume the player has rented | (empty) |
| weapon | Weapon for the costume | (empty) |
| armor | Armor for the costume | (empty) |
| oldtitle | Original custom title (view only) | (empty) |
| oldweapon | Actual weapon name (view only) | (empty) |
| oldarmor | Actual armor name (view only) | (empty) |

## Hooks
- `village` – adds the shop link in the configured village.
- `village-desc` – adds the "people emerging in costumes" line.
- `footer-weapons`, `footer-armor` – after buying new gear, re-applies the costume weapon/armor name.
- `newday` – registered, but the handler is commented out (does nothing here).
- `changesetting` – follows village renames; truncates costume names longer than 25 characters.
- `dragonkilltext` – keeps or returns the costume on a dragon kill.
- `validateprefs` – applies user-editor pref changes directly to the account.

## Database & files
No tables. Updates `accounts` (ctitle, name, weapon, armor) from the user editor. Bundled `modules/costumeshop2/translations.sql` (German translations, applies to the No. 2 shop).

## Notes
- **Depends on the original `costumeshop` module:** almost all pref reads/writes (rentleft, newtitle, oldtitle, oldweapon, oldarmor) target the `costumeshop` module's prefs, and this module's own newday code is commented out, so rental expiry only happens if the original costumeshop is installed and active. Without it costumes never expire. All shops share one rental slot.
- The footer hooks read this module's own `weapon`/`armor` prefs, which the shop never sets (it writes to `costumeshop`), so those hooks effectively only work after an admin set them in the editor.
- The file starts with `if ($_GET['op']=="download")`: if any page that loads this module has `op=download` in its URL, the module's functions are not defined and the page dies with a fatal error. Requesting `modules/costumeshop3.php?op=download` directly prints the module source.
- `$args['new']{24}` uses curly-brace string offsets, removed in PHP 8.
- `validateprefs` builds UPDATE queries from editor values without escaping (admin-only input, but a double quote in a costume name breaks the query).
