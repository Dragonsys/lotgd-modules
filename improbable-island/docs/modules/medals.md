# medals System

`improbable-island/modules/medals.php` · **Category:** Improbable · **Version:** 2009-12-15 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A simple achievement-medal library: other modules call `medals_award_medal()` to give a player a named medal with an icon, and the medals are shown as a grid of icons on the player's bio page. Uses only stock core features and would run on a stock server, but the medal icons are not included.

## What it does
- **Bio page**: shows the bio owner's medals as icons, five per row, with the medal name as alt/title text.
- **API**: `medals_award_medal($sname, $vname, $desc, $icon, $awardtext=false, $acctid=false)` adds a medal (keyed by `$sname`) if the player does not already have it, and prints `$awardtext` if given. Used e.g. by insultschool (`cuthbert_train`) and meatschool (`maiko_train`).
- No player-facing pages of its own.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| medals | Player's medals array (serialized, view only) | array() |

## Hooks
- `bioinfo` – shows the medal grid.

## Database & files
No tables. Icons are loaded from `images/medals/<icon>`, which is not in the repo.

## Notes
- `medals_award_medal()` reads the medal list of the **current** player but writes it to `$acctid`. Awarding a medal to another account overwrites that account's medals with the current player's medals plus the new one.
- Medal names are put into the `alt`/`title` attributes without escaping (they come from module code, not players).
- The empty-cell padding after a full final row closes the table but leaves an empty `<tr>` open.
