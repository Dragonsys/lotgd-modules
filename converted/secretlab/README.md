# Secret Laboratory

`secretlab.php` · **Category:** PQcomp · **Version:** 3.0.1 · **Author:** Lonny Luberts

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: the player finds a small brick building and may enter. Inside they add three of six coloured chemicals
(Blue, Green, Yellow, Red, Orange, Violet) to a base and drink the result. Each bottle gives a hint of its strength;
the total strength decides the outcome, from a small penalty (lost turns, charm or spirits) through charm, turns,
hitpoints and attack or defence buffs, up to an explosion that leaves the player at 5% hitpoints or kills them. The
jar strengths are shared module settings re-rolled on each visit.

## Installing on Resurrection
1. Copy `secretlab.php` into the game's `modules/` folder, and `lib/secretlab.php` and `lib/secretlab_func.php` into
   `modules/lib/` (the original keeps its page code there; the layout is kept).
2. Copy the 21 images from `secretlab/images/` into the game's own `images/` folder.
3. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `secretlab` 3.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'secretlab'` to `resurrection_bundled_modules()` and
   `'secretlab' => '3.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
4. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None declared. Undeclared settings `jar1`-`jar6` hold the current jar strengths (shared by all players); undeclared
preferences `oldjar`, `mix` and `strength` hold each player's picture, bottle count and running strength.

## Changes from the original
- Version raised from 2.21 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/secretlab/secretlab.zip>). Nothing else changed from the tested 3.0.
- Added the entry guard to all three PHP files and removed their closing `?>`.
- **Adding a chemical is a POST.** 1.1.2 made each bottle a GET link (picture and nav) that changed the player's mix,
  stats and the shared jars. Each bottle is now an image button in a form with the game's one-use action token, bound
  to the player and the bottle count, and its effects run in `resurrection_player_mutation()`. The six "Add ...
  Chemical" nav links are gone; the bottle buttons carry those names as their text alternative.
- The lab's entry page now only shows the lab. 1.1.2 re-rolled the six jars and emptied the mix when that page loaded;
  that now happens when the first bottle of the visit is added (its form carries `start=1`), just before that bottle
  is used, so the odds are unchanged. The picture choice (`oldjar`) is also saved only by a bottle.
- The explosions were redirects to `op=smallexplode` and `op=explode`, GET pages that cut the hitpoints or killed the
  player. The third bottle now shows that page itself and applies the effect in the same POST; a direct request for
  those ops is refused and changes nothing.
- An unknown op used to redirect to the fatal explosion (only reachable by a forged or stale link). It is now refused
  with `resurrection_refuse_page()` and changes nothing. A GET of a bottle's address is refused the same way, with a
  link back to the lab.
- The defence buffs had `"activate"=>"defence"`, which Resurrection's buff check refuses (the page would have died);
  it is now `"defense"`. In 1.1.2 `activate` did not affect how the buff works, so play is unchanged.
- Charm loss is kept at 0 or more (charm is unsigned). Hitpoint cuts are rounded to integers. Preference and setting
  reads are cast to integers before arithmetic (PHP 8).
- The markup lost `<center>`, `border` and `<p align>` (replaced by `resurrection_presentation('center')`) and the
  bottle links' unclosed `<a>` tags; the images have `alt` text.

## Limits on Resurrection
- The morgue module (which recorded the cause of death) is not part of Resurrection; that branch never runs. Its date
  format (`Y-m-D h:m:s`) is left as it was.
- As in the original: no daily limit; jar strengths are shared, so players in the lab at the same time affect each
  other; `strength` is reset only when a potion is drunk, so a visit left after one or two bottles carries its strength
  into the next.
- The event is reached from the forest, and the lab is the module's own page, so it is not one of Resurrection's
  secured events.

## Original
The unconverted module and its documentation: [`modules/secretlab.php`](../../modules/secretlab.php),
[`modules/lib/secretlab.php`](../../modules/lib/secretlab.php),
[`modules/lib/secretlab_func.php`](../../modules/lib/secretlab_func.php),
[`modules/secretlab/`](../../modules/secretlab/), [`docs/modules/secretlab.md`](../../docs/modules/secretlab.md).
