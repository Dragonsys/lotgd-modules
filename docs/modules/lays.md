# Lays

`classic-lotgd/lays.php` · **Category:** General · **Version:** 2.2 · **Author:** Hex
**Requires:** None (needs a patched lovers module that fires `loverlay`)
**Source:** lays.zip from dragonprime-reborn.ca

## Summary
In the spirit of LoRD, counts how many times each player has "got laid" with their lover. It shows the count in the stats bar, a Hall of Fame ranking, a "Top Pimp" line on the login page, and a title for prolific players.

## Resurrection compatibility
**Not planned for conversion.** A joke counter.

## What it does
- Each time the custom `loverlay` hook fires (from Hex's patched `lovers.php`, not the stock one), the player's `lays` count goes up.
- If `allowpimp` is on and the player has at least `bepimped` × DKs lays (and at least one DK), they get the title `guytitle`/`femtitle` (default Pimp / Vixen) once per DK, with a news line.
- Stats bar: "Lays" under Personal Info (per-player option).
- Hall of Fame: "Lays" ranking (`toplist` rows, 0 = all; staff can be excluded).
- Login page: shows the player with the most lays as the realm's Pimp/Vixen (`showpimp`).
- Readme note: users of version 1.0 should uninstall it first (it used an `accounts.lays` column).

## Settings
| Setting | Description | Default |
|---|---|---|
| usehof | Use Hall of Fame | 1 |
| toplist | Number of players in the Lays HoF (0 = all) | 0 |
| allowsu | Show admins/moderators in Lays HoF | 1 |
| showpimp | Show top pimp | 1 |
| allowpimp | Allow title changes | 1 |
| bepimped | Min lays per DK to be pimped | 30 |
| femtitle | Title for females | Vixen |
| guytitle | Title for males | Pimp |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| lays | Times the player got laid | 0 |
| pimped | Has user been pimped this DK | 0 |
| howmany | Times the user has been pimped | 0 |
| user_stat | Display no. of lays in stat bar | 1 |

## Hooks
- `loverlay` – counts and awards the title.
- `charstats` – stat bar entry.
- `footer-hof` – HoF nav.
- `dragonkill` – resets `pimped`.
- `index` – top pimp line on the login page.

## Database & files
Reads `module_userprefs` and `accounts`.

## Notes
- Does nothing unless the lovers module has been patched to call `modulehook("loverlay")`.
- The awarded title replaces the player's current title.
- Adult-themed wording.
