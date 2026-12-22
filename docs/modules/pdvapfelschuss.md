# PdV - Apfelschuss

`classic-lotgd/pdvapfelschuss.php` · **Category:** Der Platz der Voelker · **Version:** 1.0 · **Author:** Oliver Wellinghoff
**Requires:** wettkampf (Platz der Voelker); uses lib/fert.php from the Fertigkeiten system
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
A German player-versus-player festival stall for the Platz der Voelker: one player pays to shoot an arrow at an apple on another player's head (or deliberately at the head). The outcome uses the shooter's archery skill and can kill the volunteer. Text is German only.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving the apple-shooting stall unconverted.

## What it does
- Appears as a stall ("Schiessstand") on the Platz der Voelker during a festival, when the daily roll against `chance` succeeds (or if `appear` is forced on).
- **Shooter**: pays `preis` gold (default 250), then picks the target: apple (`ziel` 1) or head (`ziel` 2). The shooter's archery skill (`bogen`) is stored and the shooter waits. Only one shooter at a time.
- **Volunteer**: another player who visits while a shooter is waiting is offered `preis` gold to stand against the wall; accepting pays the gold and fires the shot immediately. The shooter is notified by mail and news.
- Shot: skill check `probe(bogen, mod)`, mod = -35 (apple) or -25 (head) minus 0-15.
  - Apple: result >= 0 hit, shooter gets 2 x `preis`; -20..0 head shot, volunteer dies (loses all carried gold and 5% experience); -50..-20 volunteer wounded (HP x0.75); below -50 miss.
  - Head: >= 0 volunteer dies; -50..0 wounded; below -50 miss.
  - If the alignment module is active, the shooter's alignment drops by 1 (apple) or 2 (head).
- Each player may take part once per server day (`teilnahme`). If the shooter is still waiting at their next new day, they get a mail that the crowd left and their money is lost.

## Settings
| Setting | Description | Default |
|---|---|---|
| chance | Chance (%) the stall appears during a festival | 100 |
| appear | Stall is present now | 0 |
| preis | Entry fee / volunteer payment; a hit returns double | 250 |
| schuetze | Current shooter's acctid (view only; -1 while choosing) | 0 |
| ziel | Target: 1 apple, 2 head (view only) | 0 |
| fw | Shooter's skill value (view only) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| teilnahme | Took part today | 0 |

## Hooks
- `pdvstände` (hook name with umlaut): registers the stall with the Platz der Voelker.
- `newday-runonce`: rolls whether the stall appears; resets everyone's `teilnahme`.
- `newday`: tells a still-waiting shooter that they lost their fee.

## Database & files
No tables. Code is in `modules/pdvapfelschuss/` (one file per op and per hook). Needs `lib/fert.php` in the game root (shipped as `modules/fertigkeiten/lib/fert.php`). The shooter's prize is written with a direct `UPDATE accounts` (no table prefix).

## Notes
- **PHP 8:** `auswahl2` uses `$_GET[subop]` and `get_fertigkeit(bogen)`, and `schuss` uses `$probe[wert]` - bare words that are fatal "Undefined constant" errors on PHP 8.
- **Hook file names:** the hook name `pdvstände` is Latin-1 in the source, and the include builds the file name `pdvapfelschuss_hooks_pdvstände.php` from it. In this repo the file name is stored in UTF-8, so on Linux the include will not find it unless the file is renamed with a Latin-1 name.
- If a shooter pays and abandons the page before choosing a target, `schuetze` stays at -1 and the stall is blocked for everyone (the new-day cleanup only resets a positive id).
- The shooter's 2x prize is added to the database row directly; if the shooter is online, their own session save can overwrite it.
- The run function includes `pdvapfelschuss_<op1>.php` from the `op1` URL value (safe only because of forced navigation).
- The `newday` hook passes an extra fourth argument to `set_module_setting`.
