# Adventures of 2 Warriors

`twowarriors.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Kyle Spence (Ignatus)

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A light-hearted forest event about two warriors whose names the admin sets. The player finds an old tree house and
can climb in or leave. Inside they can read chapters of a book about the two warriors, most with a random 1-in-3
outcome (lose a share of hitpoints, lose charm, find gold or a gem, a full heal, or a news line), or go to a wooden
chicken where players carve messages: a commentary area (`chickenscratch`).

## Installing on Resurrection
1. Unzip `twowarriors.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `twowarriors.php` in `modules/` and this README in `docs/twowarriors/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `twowarriors` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'twowarriors'` to `resurrection_bundled_modules()` and
   `'twowarriors' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| warrior1 | Name of the first warrior | text | Aldric (was Lykidy) |
| warrior2 | Name of the second warrior | text | Brenna (was Nightsflame) |
| hitpointslost | Percent of current hitpoints lost | range 5-50 | 30 |
| charmlost | Charm lost | range 1-5 | 2 |
| gemsgained | Gems found | int | 1 |
| goldgained | Gold found | int | 50 |

No preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/twowarriors/twowarriors.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` (and the whitespace after it) at the end of the file.
- **The two warriors' names** were the author's friends (Lykidy and Nightsflame). They were already settings; the
  defaults are now the neutral names Aldric and Brenna. A trailing backtick in a name set by an admin is dropped
  (it would break the colour codes after it).
- **Real-world references and in-jokes replaced with in-world ones:** the "Tim Hortons?" chapter is now "The Honey
  Cake Bakery?" (run to the nearest Honey Cake Bakery for hot cider and honey cakes); the police and their station in
  "The Fire Days" are now the town guard and the guardhouse; the Half Knights of the Black Rose chapter no longer
  names the author's friend "Xen" as their founder ("a forgotten hedge knight"). The rest of the text, including its
  spelling, is kept.
- **Rewards and penalties now work as the settings say.** The original read `hitpointslost`, `charmlost` and
  `gemsgained` with `get_module_pref()` (always empty, so 0) and used an undefined `$goldgained` (a PHP 8 warning,
  fatal here). They are now read with `get_module_setting()` and cast to integers: the juice and quill accidents take
  `hitpointslost` percent of current hitpoints, the clown and farmie outcomes take `charmlost` charm, the acronym
  outcome gives `gemsgained` gems, and the guard and the gods give `goldgained` gold.
- The floors are kept: a hitpoint loss never leaves less than 1 hitpoint (as in the original), and charm never goes
  below 0 (unsigned column). The hitpoint loss is rounded to a whole number.
- The quill news line said "stab himself" for everyone; it now reads "stabbed himself" or "stabbed herself".
- **The wooden chicken** uses the game's commentary API (`addcommentary()` and `viewcommentary()` from
  `lib/commentary.php`, both in Resurrection), as the original did. On Resurrection the comment form posts (with the
  session's form token) back to the chicken's page, `forest.php?op=chicken&comment=1`, where the event runs again and
  `addcommentary()` stores the comment.
- Setting labels lost their trailing spaces before the comma; the random rolls are cast to integers; `op` is read as
  text; the module is named in every `get_module_setting()`.

## Limits on Resurrection
- **The commentary area needs a live test.** Posting goes through the forest's event page (a POST to `forest.php`
  while the event is pending), which no bundled module does; the game's comment limits (`comment_post_limit`, the
  per-section posting limit) apply as in any commentary area. The section is not listed in Moderation's list of
  places (no `moderate` hook, as in the original), so moderators reach it from the chicken's page or the all-comments
  view.
- The chapter "Farmie beating" (beat up low-level players) is kept as written; it uses the game's own slang.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`classic-lotgd/twowarriors.php`](../../classic-lotgd/twowarriors.php),
[`docs/modules/twowarriors.md`](../../docs/modules/twowarriors.md).
