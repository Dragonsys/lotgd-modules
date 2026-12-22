# Rasse - Vanthira

`classic-lotgd/racevanthira.php` · **Category:** Races · **Version:** 1.2 · **Author:** Oliver Wellinghoff
**Requires:** `racehuman` must be installed (install refuses otherwise); `alignment` optional
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
A German-language race of "wanderers between worlds" from the Fertigkeiten package. Vanthira can resurrect from the graveyard with less favour, get random short buffs or debuffs after fights, and are pushed toward neutral alignment. The code uses PHP syntax removed in PHP 8.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** players below `mindk` dragon kills (default 10) see the description with a "not yet available" note; others can pick it. Home city is the `racehuman` village; new characters start there.
- **On choosing:** if the player's custom title is Ramius' slave ("Ramius' Sklave/Sklavin"), it is cleared, the name is rebuilt from title + login, and a news item announces the escape.
- **Graveyard:** a description of the Vanthira portal is added for everyone. A dead Vanthira with at least `wiedergeburt` favour (default 70) gets a link "Ich schreite hindurch!" to `newday.php?resurrection=true`.
- **New day:** after any resurrection (`spirits == -6`) the player is refunded 100 − `wiedergeburt` favour (30 by default), on the assumption that core charged 100.
- **Alignment** (if `alignment` is active): outside 43–57 the player is nudged ±2 toward neutral; beyond the alignment module's `evilalign`/`goodalign` thresholds they also lose 1 forest fight and get ±4.
- **After each battle victory:** e_rand(0,100) ≤ `senden` (default 5) gives "Drang zu senden": attack ×`sendenstärke` (1.05) for `sendendauer` (5) rounds. The next `sehnen` (default 3) points give "Sehnsucht nach Rückkehr": attack and defence ×`sehnenstärke` (0.25) for `sehnendauer` (10) rounds. Neither applies in PvP or training.
- **Mine:** `minedeathchance`% (default 70).
- Character stats show Race. Uninstall resets the race.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs after which the race is unlocked | 10 |
| minedeathchance | Percent chance to die in the mine | 70 |
| wiedergeburt | Favour a Vanthira pays for resurrection (70–90) | 70 |
| senden | Percent chance after a fight of the "urge to send" buff | 5 |
| sendendauer | Rounds the buff lasts | 5 |
| sendenstärke | Attack multiplier of the buff | 1.05 |
| sehnen | Percent chance after a fight of the "death longing" debuff | 3 |
| sehnenstärke | Attack and defence multiplier of the debuff | 0.25 |
| sehnendauer | Rounds the debuff lasts | 10 |

## Player preferences
None.

## Hooks
Each hook is in `modules/racevanthira/racevanthira_hooks_<hook>.php`:
- `chooserace`, `setrace` — race option, home city, Ramius-slave title removal.
- `newday` — favour refund, alignment balancing.
- `graveyard-desc` — portal description and cheaper resurrection link.
- `battle-victory` — random buff/debuff.
- `charstats` — Race line.
- `raceminedeath` — mine death chance.

## Database & files
No tables. Helper folder `modules/racevanthira/` holds install/uninstall, city check and per-hook files. Updates `accounts.race` on uninstall.

## Notes
- **PHP compatibility:** unquoted array keys such as `$session[user][turns]` and `$session[user][ctitle]` (fatal "undefined constant" errors on PHP 8).
- The favour refund triggers on every resurrection new day, including normal 100-favour resurrections through Ramius, so Vanthira always get the refund. Whether core actually deducts 100 favour on the portal link depends on core's resurrection handling, which the module does not check.
- The portal link text hard-codes "70 Gefallen" regardless of `wiedergeburt`.
- A missing brace in the alignment code makes the ±2 nudge also apply in the extreme cases, on top of ±4.
- `$resline` is not a global in `dohook`, so race links lose the resurrection parameter.
