# Garland's Stables

`garlandstable.php` · **Category:** PQcomp · **Version:** 3.0.1 · **Author:** Lonny Luberts

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds Garland's Stables to the village you choose. Garland sells an ostrich egg as a mount. Over many game days the egg
hatches and the ostrich grows through four stages (Baby, Juvenile, Adult, Mature), each a stronger mount with more forest
fights. A mount you already own is taken in part payment, at two thirds of its gold and gem cost. Installing the module adds
the five ostrich mounts to the game, switched off, so the normal stables do not sell them.

## Installing on Resurrection
1. Unzip `garlandstable.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `garlandstable.php` in `modules/`, its banner and `LICENSE` in `assets/garlandstable/` and this README in
   `docs/garlandstable/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `garlandstable` 3.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'garlandstable'` to `resurrection_bundled_modules()` and
   `'garlandstable' => '3.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| garlandloc | The village where Garland's Stables appears | the game's village name |
| eggid, babyid, juvenileid, adultid, matureid | The ids of the five mounts (set by the install; do not change them) | set by the install |

Player preferences, kept by the module: `eggage` (days of age of the egg or ostrich, 0 when none), `garlandstable` (admin access, never used by the original and kept only so saved values stay).

| Stage | Reached at age over | Gems | Gold | Extra forest fights | Buff rounds |
|---|---|---|---|---|---|
| Egg | at purchase (age 1 to 10) | 10 | 100000 | 0 | 500 |
| Baby Ostrich | 40 | 12 | 125000 | 2 | 200 |
| Juvenile Ostrich | 80 | 15 | 150000 | 4 | 300 |
| Adult Ostrich | 120 | 17 | 175000 | 6 | 400 |
| Mature Ostrich | 160 | 20 | 200000 | 9 | 500 |

## Changes from the original
- Version raised from 2.12 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/garlandstable/garlandstable.zip>). Nothing else changed from the tested 3.0.
- The original kept its pages in a `modules/lib/garlandstable*.php` support folder started by `<?`. Everything is now in the one module file, so there is no support folder to copy.
- The installer used `mysql_query()`, which PHP 8 does not have, so the mounts were never made. It now looks each mount up by name with a bound query and adds the missing ones
  (so installing again or upgrading never makes a second set), and stores their ids in the settings.
- The uninstall deletes the five mounts and their settings, and pays back every player who still owns one, as the mount editor does when it deletes a mount:
  the mount's full gems, and its gold into the bank, and the player has no mount. The original left players pointing at mounts that no longer existed.
- Buying the egg is a form with the game's tokens: opening the page only shows the price. The funds (with the part payment) are checked again inside
  the one transaction that changes the mount, the gold, the gems and the age, so a form sent twice, made by hand, or sent after the gold changed is refused and nothing is changed.
  The other modules are told of the new mount through the same hooks the game's stables use (`stable-mount`, `boughtmount`).
- The price shown is the Egg mount's own price, not the hard-coded "100000 gold and 10 gems" of the original, so editing the mount in the mount editor works.
- A real new day ages the ostrich; the early resurrection (Ramius), which also asks for the new day hook, does not.
- The page has its own banner picture (`assets/garlandstable/scene.webp`), shown through the game's `scene` hook (Resurrection Enhanced 1.8.0 or later).
 
- Colour codes are removed from the setting labels, the author credit is plain text (the original printed a link and an inline style), and the typos "Ostirch" and "that is has" are fixed.
- The ostrich buffs are written with `serialize()` from arrays instead of long hand-made strings.

## Limits on Resurrection
- Unchanged from the original: a Mature Ostrich is taken back for more than the egg costs (two thirds of 200000 gold is 133333, the egg is 100000), so a player can trade it in for the egg and gain 33333 gold and 3 gems. Lower the Mature Ostrich price in the mount editor, or raise the egg price, if that matters in your game.
- The ostrich buffs (up to x1.9 attack and defence and 9 forest fights) are much stronger than the normal mounts; review the balance before you enable the module.
- The banner needs the game's `scene` hook with the `file` key (Resurrection Enhanced 1.8.0 or later).
- A player whose mount is removed by the uninstall keeps the mount's buff until their next new day, as when the mount editor deletes a mount.

## Original
The unconverted module and its documentation: [`classic-lotgd/garlandstable.php`](../../classic-lotgd/garlandstable.php),
its support files [`classic-lotgd/lib/garlandstable.php`](../../classic-lotgd/lib/garlandstable.php),
[`classic-lotgd/lib/garlandstable_install.php`](../../classic-lotgd/lib/garlandstable_install.php),
[`classic-lotgd/lib/garlandstable_newday.php`](../../classic-lotgd/lib/garlandstable_newday.php) and
[`docs/modules/garlandstable.md`](../../docs/modules/garlandstable.md).
