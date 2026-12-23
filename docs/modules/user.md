# User

`classic-lotgd/user.php` · **Category:** Administrative · **Version:** 0.03 · **Author:** Arvex
**Requires:** None
**Source:** user.zip from dragonprime-reborn.ca

## Summary
A German admin tool for punishing individual players through their module preferences: a big message on login, reduced turns for a number of days, banishment to the shades, and removal of donation points. Also adds a "refresh" link in one village. Marked beta by its author.

## Resurrection compatibility
**Not planned for conversion.** A German punishment tool set through player preferences, marked beta by its author. The converted copy is removed.

## What it does
All punishments are set by an admin in the player's preferences in the user editor (labels are in German).
- **Punishment on** (`on`): on each new day the player sees `txt` in large text.
  - If `wrp` and `wrt` are both above 0, the player loses `wrp` % of their turns each new day for `wrt` days; `wrt` and `wrc` count down. When `wrc` reaches 0 the punishment switches itself off.
  - If `sr` is on, the player is killed (alive off, 0 HP, 0 turns), a news line says the judge banished them to the shades, and the village nav is blocked for that page.
- **In the shades** (while `sr` is on): every shades page sets grave fights (`srr`), favour (`srg`) and/or soul points (`srs`) to 0.
- **Donation points**: on the next new day, `dp` points are taken from the player's donation total (then reset to 0), or all points if `dpall` is on. This works even when `on` is off.
- **Village refresh link**: in the village named in `ort`, an "Aktualisieren" (refresh) nav linking to `village.php?refresh=1` is added under the info heading.

Messages are in German and refer to a judge NPC named "Scharfrichter Mythenmetz".

## Settings
| Setting | Description | Default |
|---|---|---|
| ort | Village that gets the refresh link | capital |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| on | Punishments on | 0 |
| txt | Text shown in large type | (empty) |
| wrp | Reduce the player's turns by X % | 0 |
| wrt | Reduce turns for X game days | 5 |
| wrc | Days remaining (view only) | (empty) |
| sr | Banish the player to the shades | 0 |
| srg | Set favour to 0 | 0 |
| srr | Set grave fights to 0 | 0 |
| srs | Set soul points to 0 | 0 |
| dp | Remove X donation points | 0 |
| dpall | Remove all donation points | 0 |

## Hooks
- `newday`: applies punishments and donation-point removal.
- `shades`: zeroes grave fights, favour and soul points while banished.
- `village`: adds the refresh link.
- `changesetting`: follows a rename of the capital for `ort`.

## Database & files
No tables. Code is split into `modules/arvex/user/` (`user_install.php`, `user_newday.php`, `user_shades.php`, `user_village.php`, `user_changesetting.php`).

## Notes
- Banishment (`sr`) repeats every new day until an admin turns `on` or `sr` off; with `wrp` at 0 nothing ever turns it off automatically. The shades zeroing also continues as long as `sr` is on, even if `on` is off.
- The shades hook writes a debuglog entry on every shades page view while active.
- Source files use Latin-1 umlauts, which may display wrongly on a UTF-8 server.
