# The Mad Monk

`madmonk.php` · **Category:** Forest Specials · **Version:** 2.0.2 · **Author:** ges

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
The player finds a monk in a ruined tower and may approach him (a fight) or leave. The Mad Monk's attack, defense and
hitpoints are the player's times the `atk`, `def` and `hp` settings, and he shouts a random taunt on each fight page.
Beating him gives 10% of current experience and 1 to `mxs` "scrolls of ancient wisdom": each raises a specialty by a
level, either the player's own or (with `aug`) a random one of the game's specialties, all the same one with `rdm`.
A player with no specialty cannot read them.

## Installing on Resurrection
1. Unzip `madmonk.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `madmonk.php`
   in `modules/` and this README in `docs/madmonk/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `madmonk` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'madmonk'` to `resurrection_bundled_modules()` and
   `'madmonk' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| aug | Allow users to receive knowledge outside their specialty | bool | 1 |
| rdm | Each scroll in a bundle is for the same specialty | bool | 1 |
| mxs | Maximum number of scrolls to find | int | 3 |
| atk | Monk attack as a multiple of the player's attack | floatrange 0-2 | 1.3 |
| def | Monk defense as a multiple of the player's defense | floatrange 0-2 | 1.3 |
| hp | Monk hitpoints as a multiple of the player's maximum hitpoints | floatrange 0-2 | 1.2 |

| Preference | Description | Type | Default |
|---|---|---|---|
| encounter | The forest encounter id of the fight the player is in (empty when none); shown only | viewonly | (empty) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/madmonk/madmonk.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 2.0.1.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **The fight is handed to the forest** (Resurrection refuses a fight inside an event):
  1. "Approach" shows the original's line, ends the event and stores the Mad Monk as an ordinary forest fight (the
     original's stats, rounded to whole numbers; level = player level - 1, at least 1 where the original gave 0 at
     level 1), after the forest's own check that the player may start a fight; the stored fight is checked again with
     the forest's reader. If either check fails, nothing is stored and the monk vanishes up the stairs (the event ends).
  2. That page has one link, **Fight the Mad Monk**, to the forest's fight page (`forest.php?op=fight`). This is one
     more click than the original.
  3. Starting the fight costs no forest turn, as in the original.
  4. **The taunts** now come from the `battle` hook, only for this fight (the `encounter` preference must equal the
     fight's id), one per fight page as before. The `<big>` wrappers around them are dropped (raw HTML in the
     battle log).
  5. **Win** (`battle-victory` hook, same check): 10% of current experience and the scrolls, with the original's texts.
     The monk carries 0 gold and 0 experience, so the page also says "You have slain Mad Monk!" and "You receive 0
     total experience!".
  6. A flawless win gives no extra turn (`denyflawless`), and the forest's random gem on a win is suppressed through
     `alter-gemchance` (1 in 2147483647).
  7. **Loss** (`battle-defeat` hook): only clears the preference; the forest kills the player. The original's
     "knocks you out cold" line is the monk's win line, shown by the forest's defeat page.
- **The scrolls and Resurrection's specialties.** Each scroll still calls `increment_specialty()`, which fires the
  `incrementspecialty` hook; Resurrection's bundled Dark Arts, Mystical Powers and Thieving Skills modules answer it
  for the player's current specialty (a level, and a use point every third level). With `aug` the module picks a
  random key from the `specialtynames` hook (DA, MP, TS with the bundled modules) and passes it as
  `increment_specialty()`'s second argument, which switches the player's specialty for that call and puts it back, as
  the original did by hand.
  - `$colors` was never defined (PHP 8 warnings, fatal here): the colours now come from the `specialtycolor` hook,
    with `` `7 `` as the fallback, as intended. The unused `$skills` lookup is gone.
  - `rand()` is now the game's `e_rand()` (same ranges). With no active specialty module (an empty
    `specialtynames` list) the scrolls cannot be read, instead of `rand(0,-1)` failing.
  - `mxs` is at least 1; settings are cast to numbers and read with the module named.
- New hooks: `battle`, `battle-victory`, `battle-defeat`, `alter-gemchance`, `creatureportrait` (humanoid portrait),
  `newday` (clears an `encounter` left by a fight that ended another way). New view-only preference `encounter`.
- `op` is read as text; an unknown step ends the event.

## Limits on Resurrection
- **Death uses the forest's rules and news.** The original took 10% of experience and no gold; the forest's defeat
  takes all gold on hand as well, and the `forestexploss` setting's percent of experience (10% by default). The news
  line is the forest's ("has been slain in the forest by Mad Monk" with a taunt), not "entered a strange monastary,
  and did not return.". The dead player gets the forest's "Daily news" link instead of "Return to the Shades".
- **Run** is the forest's (1 in 3 succeeds, no reward and no penalty). The original offered Run but had no step for
  it, so its Run simply left the event.
- **The win page reads as a forest win** (above), and the forest raises the player to at least 1 hitpoint.
- The monk gets none of the forest's usual creature adjustments (`buffbadguy`, `creatureencounter`), as in the
  original.
- With `aug` on, a scroll can raise a specialty the player does not have, as in the original. The bundled specialty
  module of that specialty prints "You gain a level in ..." and raises its `skill` pref (and a use point every third
  level); at each new day the bundled modules give uses for every specialty's skill (skill / 3), so those uses exist
  even though the player's own specialty is another. Third-party specialty modules may behave differently.
- As in the original, the event has chance 100 and no daily limit.
- Another module's `alter-gemchance` hook that runs after this one could change the gem chance back.

## Original
The unconverted module and its documentation: [`classic-lotgd/madmonk.php`](../../classic-lotgd/madmonk.php),
[`docs/modules/madmonk.md`](../../docs/modules/madmonk.md).
