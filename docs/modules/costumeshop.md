# Costume Shop

`classic-lotgd/costumeshop.php` · **Category:** Village · **Version:** 1.4 · **Author:** Booger
**Requires:** None

## Summary
A seasonal shop ("Haunter's Lodge" for Halloween, or "Costume Shop" with Christmas text) where players rent a costume for a few game days. The costume replaces their custom title and renames their weapon and armour, then everything is restored when the rental ends.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving the costume shop out, because I'm not offering holiday modules on Resurrection Enhanced.

## What it does
- When `open` is on, the village set by `shoploc` (default capital) gets a market nav ("Haunter's Lodge", or "Costume Shop" if `christmastxt`) and a line in the village description.
- Renting costs `cost` x player level gold (default 10 per level). A player can only have one costume at a time.
- Five configurable costumes (default Ghost, Pirate, Skeleton, Vampire, Zombie), each with an optional custom weapon and armour name (e.g. Ghost: "Ball and Chain" and "Sheet"). Empty costume slots are hidden; if all are empty a Clown costume (Cream Pie, Clown Nose) is offered. Players with any donation get an extra donator-only costume if `lodgecostume` is set.
- Renting saves the player's custom title, weapon and armour names, sets the costume as custom title, and renames the weapon/armour (keeping any +1/-1 suffix). Buying new gear at the weapon/armour shops while costumed re-applies the costume names.
- **Rental time:** `rentaltime` game days (default 2), counted down on new days (not on resurrection). When it ends, the title and gear names are restored. If the player changes their title in the meantime, the costume is returned early (title not restored).
- **Dragon kills:** if `keepdk` is off, a rental with 2+ days left is returned at the dragon kill (with a message on the next new day); if on, the costume gear names are re-applied and one extra day added.
- **User editor:** staff can costume a player by editing the module prefs, or remove a costume by setting days left to 0; the module updates the account directly.
- Costume names over 25 characters are truncated when saved in settings.

## Settings
| Setting | Description | Default |
|---|---|---|
| open | Is the shop open (close it instead of disabling the module) | 0 |
| shoploc | Village where the shop appears | game's village name (capital) |
| rentaltime | Game days a costume is kept | 2 |
| keepdk | Keep the costume after a dragon kill | 0 |
| cost | Gold per player level to rent | 10 |
| christmastxt | Use Christmas texts | 0 |
| costume1–5 | Costume names (max 25 chars) | Ghost, Pirate, Skeleton, Vampire, Zombie |
| weapon1–5 | Custom weapon names | Ball and Chain, Pirate's Cutlass, Skeletal Sword, Fangs, Filthy Hands |
| armor1–5 | Custom armour names | Sheet, Eyepatch, Skeletal Helmet, Cape, Ragged Clothes |
| lodgecostume | Donator-only costume | (blank) |
| lodgeweapon | Donator costume weapon | (blank) |
| lodgearmor | Donator costume armour | (blank) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| rentleft | Days left until returning the costume (0 removes it) | 0 |
| newtitle | Costume title rented | (blank) |
| weapon | Costume weapon | (blank) |
| armor | Costume armour | (blank) |
| oldtitle | Original custom title (view only) | |
| oldweapon | Actual weapon name (view only) | |
| oldarmor | Actual armour name (view only) | |

## Hooks
- `village` – shop nav.
- `village-desc` – "Visitors are emerging..." line.
- `footer-weapons`, `footer-armor` – re-apply costume gear names after buying.
- `newday` – counts down and returns the costume.
- `changesetting` – follows village renames; truncates long costume names.
- `dragonkilltext` – keeps or returns the costume at a DK.
- `validateprefs` – applies/removes costumes edited in the user editor.

## Database & files
None of its own; edits `accounts` (ctitle, name, weapon, armor) from the user editor.

## Notes
- Turning the module off while players are costumed leaves them stuck with the costume; the settings note says to close the shop instead.
- Hardening (user editor, staff only): the `validateprefs` hook builds SQL from the user id and the edited pref values without escaping; a costume or gear name containing a double quote would break it.
- Uses `$string{24}` offset syntax, which PHP 8 no longer accepts (parse error).
