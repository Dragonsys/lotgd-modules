# Rasse - Vampir

`classic-lotgd/racevampir.php` · **Category:** Races · **Version:** 1.1 · **Author:** Oliver Wellinghoff
**Requires:** `racehuman` must be installed (install refuses otherwise); `alignment` optional
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
A German-language Vampire race from the "Fertigkeiten" (skills) package. Vampires wake each day with extra hit points and a bloodlust combat buff that lasts a random number of rounds; once it wears off they fight slightly worse for the rest of the day. Good alignment hurts them. The code uses PHP syntax removed in PHP 8.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The race it adds cannot be played here: once a player picks it, the new day stops working. The module puts a non-bundled race into `accounts.race` through `chooserace`/`setrace`, and the check at `lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source (`resurrection_newday_validate()`) throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll.

## What it does
- **Race choice:** players below `mindk` dragon kills (default 35) see a description saying the race unlocks later; others can pick it. Home city is the `racehuman` village; new characters start there and become its newest resident.
- **Every new day:**
  - Hit points multiplied by 1.05 (≤10 DKs), 1 + DKs/100 (11–49 DKs) or 1.5 (50+ DKs).
  - Buff "Adrenalinschub und Blutdurst" (bloodlust): attack +≈1+floor(level/5), defence +≈1+floor(level/10). It lasts a random number of rounds between (turns − FF dragon points)/0.3 and that plus the number of FF dragon points.
  - With `alignment` active: alignment above 50 but not above the alignment module's `goodalign` costs 2 alignment; above `goodalign` costs 3 alignment, 1 forest fight and half the hit points.
- **After the bloodlust ends:** every battle victory (re)applies "Befriedigter Jagdtrieb" (sated), lowering attack by about 1+floor(level/10) and defence likewise, for the rest of the day.
- **Mine:** `minedeathchance`% (default 25), escaping as a bat.
- Character stats show Race. The race text points to a library (`biblio`) entry if that module is active.
- Uninstall resets Vampir players' race.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for a Vampir to die in the mine | 25 |
| mindk | DKs after which the race is unlocked | 35 |

## Player preferences
None.

## Hooks
Each hook is in its own file `modules/racevampir/racevampir_hooks_<hook>.php`:
- `chooserace`, `setrace` — race option and home city.
- `newday` — HP bonus, bloodlust buff, alignment penalty.
- `battle-victory` — applies the "sated" debuff once bloodlust is gone.
- `charstats` — Race line.
- `raceminedeath` — mine death chance.

## Database & files
No tables. Helper folder `modules/racevampir/` holds install/uninstall, city check and per-hook files. Uninstall updates `accounts.race`.

## Notes
- **PHP compatibility:** the newday file uses `each()` (removed in PHP 8) and unquoted array keys like `$session[user][turns]` and `$session[bufflist][Blutdurst]` (fatal "undefined constant" errors on PHP 8).
- `$resline` is not imported as a global in `dohook`, so the race link loses the resurrection parameter.
- The "unlocked later" text is shown to low-DK players instead of hiding the race.
- Shares the theme (not the race name) with `racevamp`/`racevampire`; this one uses race name "Vampir".
