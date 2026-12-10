# Streets

`streets.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Radioactivebloke

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Reduces village clutter by moving village links onto four "street" pages (Blades Boulevard, Market Street, Tavern
Street and Info Alley, under an "Avella Streets" heading), each listing up to 10 links the admin types into the module
settings, plus a shared chat (section `streets`). A "Main Street" section in the village holds up to 10 more
admin-defined links. Links configured for the four streets are hidden from the village itself. Staff get a "Street
Configuration" link to the module settings.

## Installing on Resurrection
1. Copy `streets.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `streets` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'streets'` to `resurrection_bundled_modules()` and
   `'streets' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it, and fill in
   the links in its settings.

## Settings
For each street, 10 text/link pairs (type `text`, all empty by default):

| Setting | Description | Default |
|---|---|---|
| msa1–msa10 / msl1–msl10 | Main Street nav text / link | (empty) |
| bba1–bba10 / bbl1–bbl10 | Blades Boulevard nav text / link | (empty) |
| ma1–ma10 / ml1–ml10 | Market Street nav text / link | (empty) |
| ta1–ta10 / tl1–tl10 | Tavern Street nav text / link | (empty) |
| ia1–ia10 / il1–il10 | Info Alley nav text / link | (empty) |

A link is a game address such as `lodge.php` or `runmodule.php?module=xyz`; to hide it from the village it must match
the village's own link exactly.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/streets/streets.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Removed `require_once("common.php")` from the top of the file (already loaded by the game).
- Removed the colour/bold codes from the author text (shown escaped).
- **Behaviour fix:** the blocking loop used `switch($i)` with `case ($i<=10):`, which always matched the first case,
  so only Blades Boulevard links were hidden from the village (doc Notes). It is now `switch(true)`, so Market,
  Tavern and Info Alley links are hidden from the village too, as intended.
- **Behaviour fix:** Main Street links went through `op=redir&url=<link>`, redirecting to whatever URL the request
  named (any player could craft one to jump to any page, bypassing the game's navigation check, or to another site),
  and a link containing `&` was cut off. The nav now passes the slot number (`op=redir&n=3`) and the module redirects
  to that slot's configured link, so links with `&` work; a missing or empty slot is refused with a framed page back
  to the village.
- The blocked link is cast to string before `blocknav()`.

## Limits on Resurrection
- All four streets share one chat section, as in the original; it is not on the Moderation list.
- "Avella Streets" is hard-coded.
- The staff link is added under a "Mechanics" heading in the `superuser` hook; Resurrection's staff shell lists it
  among the module editors.

## Original
The unconverted module and its documentation: [`modules/streets.php`](../../modules/streets.php),
[`docs/modules/streets.md`](../../docs/modules/streets.md).
