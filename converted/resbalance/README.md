# Resurrection Balance Protection

`resbalance.php` · **Category:** Underworld · **Version:** 2.0.1 · **Author:** Lisstrielle

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Penalties for the day a player comes back through Ramius's resurrection ritual (not for a normal new day). A player with
at least `dkff` dragon kills loses forest fights: `ffpenalty` plus a random number from 1 to dragon kills divided by
`dkilldiv` plus a random number from 1 to the player's resurrections. With the Cities module the text also names a travel
loss (see Limits). With `masterlimit` on, a player with at least `dkmaster` dragon kills cannot face their master that
day. The preference `seenmaster` follows the master flag when the player is in the Shades.

## Installing on Resurrection
1. Unzip `resbalance.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `resbalance.php` in `modules/` and this README in `docs/resbalance/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `resbalance` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'resbalance'` to `resurrection_bundled_modules()` and
   `'resbalance' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| ffpenalty | The forest fight penalty for a resurrection | int | 6 |
| dkff | The dragon kills from which the forest fight penalty applies | int | 3 |
| multbydkill | Multiply the forest fight penalty by the dragon kills (not used, as in the original) | bool | 1 |
| dkilldiv | The dragon kills are divided by this in the random part | int | 3 |
| trpenalty | The travel penalty for a resurrection (Cities only) | int | 6 |
| dktr | The dragon kills from which the travel penalty applies | int | 15 |
| masterlimit | Restrict the master to the system's new day | bool | 1 |
| dkmaster | The dragon kills from which the master is restricted | int | 1 |
| suapply | Apply to superusers (not used, as in the original) | bool | 1 |

| Preference | Description | Type | Default |
|---|---|---|---|
| seenmaster | Has this person seen their master today | bool | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/resbalance/resbalance.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- **A fatal error on every resurrection.** The original's debug line had `$tr.penalty` (a constant that does not exist), which
  stops the page on PHP 8 whenever a player is resurrected. It is the penalty that was meant, and the "Restricted Master"
  text, which was the wrong way round, now says Yes only when the master was restricted.
- The values the original read without setting them are set: `$ffpenalty` and `$ffleft` (undefined for a player below
  `dkff`), `$dktr` (never read from the setting, so the travel text showed for everyone), and in the `shades` hook the
  player's dragon kills and `dkmaster` (it used undefined variables, so it only depended on `masterlimit`).
- The numbers are read as whole numbers: the random ranges used a float (dragon kills divided by `dkilldiv`) and a
  `dkilldiv` of 0 divided by zero; it is now at least 1. A negative `ffpenalty` or `trpenalty` counts as 0, and the
  turns never go below 0.
- The game tells the module a resurrection with the text `true` for the ritual and an empty text for a normal day; the module
  applies the penalties only for `true`. The favour, soul points and torments are not touched (the ritual refuses a
  changed one); only the turns and the master flag are.
- The settings' heading rows `"Resurrection Balance Settings, title"` and `"Resurrection Balance, title"` had a space
  before `title` (so they were settings, not headings), and the `seenmaster` preference was typed `bool,0`; they are
  `...,title` and `bool|0`.

## Limits on Resurrection
- The settings `multbydkill` and `suapply` are not used by the module (as in the original); they are kept so a stored
  value is not lost.
- The travel penalty is only a line of text, as in the original (nothing takes travel away), and it shows only when the
  Cities module is active, which Resurrection does not have, so it never appears here.

## Original
The unconverted module and its documentation: [`classic-lotgd/resbalance.php`](../../classic-lotgd/resbalance.php),
[`docs/modules/resbalance.md`](../../docs/modules/resbalance.md).
