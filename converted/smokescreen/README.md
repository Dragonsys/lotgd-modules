# Smoke Screen

`smokescreen.php` · **Category:** Lodge · **Version:** 2.0.1 · **Author:** JT Traub

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Hunter's Lodge item: for donation points (default 100) a player buys a smoke ampule. Thrown before a fight it weakens the
next creature (attack and defense to nine tenths, its blows to 95%) for that whole fight; thrown at Lonestrider's thieves
(the `thieves` module) it may let the player escape the encounter. An ampule is a dud with the `chancefail` percent chance
(default 20) and is used up either way.

## Installing on Resurrection
1. Copy `smokescreen.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `smokescreen` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'smokescreen'` to `resurrection_bundled_modules()` and
   `'smokescreen' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| cost | Donation points for one ampule | whole number 0-1000000 | 100 |
| chancefail | Percent chance an ampule is a dud | 0 to 100 | 20 |

| Preference | Description | Type | Default |
|---|---|---|---|
| hassmoke | Ampules the player holds | whole number 0-1000000 | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/smokescreen/smokescreen.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- **Buying is a POST that spends the points correctly** (scope `smokescreen-buy`): one-use action token, points rechecked on
  the locked account, a refusal with a way back, a negative price counted as 0, the purchase written to the debug log.
- **The smoke is thrown before the fight, from the forest.** The original added its ampule to the fight screen through the
  `fightnav-specialties` and `apply-specialties` hooks, which Resurrection's forest fight never calls for modules (its fight
  screen offers only the bundled specialties). The forest now lists "Create smokescreen (N ampules left)" under "Diversion"
  while the player holds an ampule and no smoke hangs about; it opens a page with one POST button (scope `smokescreen-use`),
  as thiefden does with its goods. A successful throw puts the `smoke` buff on the player: enemy attack and defense x0.9,
  enemy damage x0.95, lasting until the end of the next fight.
- The throw is refused (and no ampule is used) while an event or a stored fight is running, while smoke already hangs about,
  when the player is dead or has no ampule, and for a stale or forged form.
- **The escape from the thieves works only with the `thieves` module.** The option shows in the thieves' encounter only
  when `thieves` is active and its event is the one running (and, as in the original, not for an elf the thieves leave
  alone). Without `thieves` it is hidden and the addresses refuse. A throw is a POST (scope `smokescreen-throw`); a working
  ampule ends the encounter and offers a way back to the forest, a dud offers "Stand and Fight!" so the encounter goes on.
- One roll decides a throw: the original's fight and thieves rolls differed in their ranges; both now use an exact `chancefail`
  percent chance (0 never fails, 100 always does).
- The hooks `fightnav-specialties`, `apply-specialties`, `battle-victory` and `battle-defeat` are no longer registered, as they
  never fire here or were not needed. Every throw is written to the debug log.

## Limits on Resurrection
The smoke buff ends at the end of the next fight of any kind (a training or PvP fight would use it up) and a new day removes
it. The escape needs `thieves`, which is not part of this conversion batch.

## Original
The unconverted module and its documentation: [`modules/smokescreen.php`](../../modules/smokescreen.php),
[`docs/modules/smokescreen.md`](../../docs/modules/smokescreen.md).
