# Spam blocker - list.php

`listspam_blocker.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Eric Stevens

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Rate-limits the public "List Warriors" page (`list.php`) by class-C subnet (the first three parts of the visitor's IP
address). Each hit counts once, or five times when the `c` parameter starts with `1-`. Once a subnet passes 20 counted
hits, visitors from it who are not signed in get a "Too many accesses... try again tomorrow" page; signed-in players
are never blocked. About one hit in 50 clears out subnets first seen more than a day ago.

## Installing on Resurrection
1. Unzip `listspam_blocker.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `listspam_blocker.php` in `modules/` and this README in `docs/listspam_blocker/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `listspam_blocker` 2.0.1 is on the
   game's compatible module list, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On
   Resurrection itself, which installs only its bundled modules, add `'listspam_blocker'` to
   `resurrection_bundled_modules()` and `'listspam_blocker' => '2.0.1'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so
   add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None declared. The module keeps its counters in an undeclared module setting, `lists` (a serialized array of
subnet => add time and access count).

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/listspam_blocker/listspam_blocker.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- `$_GET['c']` is read with `?? ''` (it is often missing; an undefined key is fatal on Resurrection).
- The subnet is built with `?? ''` for the second and third parts, so an IPv6 address (no dots) no longer reads
  undefined array keys; an IPv6 visitor is counted by its whole address.
- The access count and add time are read with `?? 0` and cast to integers, and the final over-the-limit check uses
  `?? 0`, because the cleanup can remove the visitor's own entry just before it is read.
- The signed-in check uses `empty()` so a missing `loggedin` key cannot throw.
- `unserialize()` of the stored list is called with `allowed_classes => false` (it only ever holds arrays).
- Removed the unreachable `exit()` after `page_footer()` (which already ends the request).
- **Behaviour change (bug fix):** the cleanup compared each add time with `date("-1 day")`, which is a formatted date
  string, not a time, so nothing was ever removed and a subnet that passed 20 hits stayed blocked forever. It now uses
  `strtotime("-1 day")`, so a subnet's counter really does reset about a day after it was first seen, as the block
  message ("in the last 24 hours ... try again tomorrow") always said.

## Limits on Resurrection
- The whole list is still rewritten to the module setting on every `list.php` hit, and `debug($lists)` still dumps the
  tracked subnets to staff who see debug output (as in the original).
- The block page rebuilds the template header itself, as the original did; it has the standard title and no scene alt
  text of its own.

## Original
The unconverted module and its documentation: [`classic-lotgd/listspam_blocker.php`](../../classic-lotgd/listspam_blocker.php),
[`docs/modules/listspam_blocker.md`](../../docs/modules/listspam_blocker.md).
