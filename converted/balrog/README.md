# The Balrog

`balrog.php` · **Category:** Forest Specials · **Version:** 2.0.2 · **Author:** John M

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A rare forest event (weight 15) for veteran players: a Balrog attacks near the town. Players with `mindk` dragon kills
or fewer only feel a chill. Others may stand or flee. Standing is a fight against a Balrog one level above the player
with scaled attack, defense and hitpoints, while a 15-round "Flaming Aura" burns the player. A win gives a large
experience reward, a full heal, gold, charm and possibly gems; a loss is death. Fleeing costs 5 charm and puts two
lines in the news.

## Installing on Resurrection
1. Unzip `balrog.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `balrog.php` in
   `modules/` and this README in `docs/balrog/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `balrog` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'balrog'` to `resurrection_bundled_modules()` and
   `'balrog' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | Dragon kills a player must exceed to meet the Balrog | 10 |
| atk | Multiplier of the player's attack for the Balrog's attack (0–2) | 1.3 |
| def | Multiplier of the player's defense for the Balrog's defense (0–2) | 1.3 |
| hp | Multiplier of the player's max hitpoints for the Balrog's hitpoints (0–2) | 1.2 |

One player preference, shown only (not editable):

| Preference | Description | Default |
|---|---|---|
| encounter | The forest encounter id of the Balrog fight the player is in (empty when none); set when the fight starts, cleared when it ends | (empty) |

## Changes from the original
- Version raised from 1.5 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/balrog/balrog.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. The charm gem roll now uses `e_rand()` instead of `rand()`. Nothing else changed from 2.0.1.
- Added the entry guard; dropped the closing `?>`.
- **The fight is handed to the forest.** In 1.1.2 the event ran the fight itself (`battle.php` and `fightnav()` while
  `specialinc` was set). Resurrection refuses that: its forest combat will not run while an event is pending, and it
  only continues stored fights of the forest's own shape. Now, on **Stand**:
  1. The event page ends the event and stores the Balrog as an ordinary forest fight (type `forest`, a fresh encounter
     id, the original's name, weapon, level, attack, defense and hitpoints), after the forest's own check that the
     player may start a fight (alive, hitpoints above 0, no other fight stored). The stored fight is checked again with
     the forest's own reader; if either check fails, nothing is stored, no aura is applied, and the Balrog "turns away
     towards the mountains" instead (new text).
  2. Only then is the Flaming Aura applied and the "You draw your weapon" text and the adventurer's scream shown. The
     player gets one link, **Fight the Balrog**, to the forest's fight page (`forest.php?op=fight`): Fight and Run
     buttons and specialty abilities, each round a POST on the forest's own route.
  3. Starting the fight costs no forest turn, as in the original.
  4. A win or a loss is settled by the forest (`forestvictory()` / `forestdefeat()`). The Balrog carries 0 gold and 0
     experience; the module's own reward runs from the `battle-victory` hook, only for this fight (the preference must
     equal the fight's encounter id): the original's experience formula (15% of experience, ×0.8 above level 9, ×1.2
     below level 6, +20 at level 1), the full heal, the fixed gold (3 × max hitpoints + 123), +5 charm, the news line,
     and the Dryad (charm raised to 10) or the townspeople's gems (charm 100 or more), with the original's texts.
  5. A flawless win gives no extra turn (the original gave none): the fight carries the forest's `denyflawless` text.
     The forest's random gem on a win is suppressed through `alter-gemchance` (the chance becomes 1 in 2147483647, the
     nearest the forest's roll allows to "never").
  6. The death text (whip, "I told you so!", gold taken) is the Balrog's win line, shown by the forest's defeat page.
- Clicking **Stand** used to run the first round at once; now it opens the fight page and the first round is the Fight
  button there (one more click).
- The Flaming Aura buff now has `expireafterfight`, so it ends with the fight however the fight ends (the forest
  removes such buffs on a win, a loss and a successful Run). The original stripped it on a win or a loss; with Run now
  possible it would otherwise burn the player in their next fight. Its maximum damage is a whole number.
- New hooks: `battle-victory`, `battle-defeat` (clears the preference, strips the aura), `alter-gemchance` (above),
  `newday` (clears a preference left by a fight that ended another way, e.g. a successful Run, unless that fight is
  still stored) and `creatureportrait` (the Balrog's card shows the demon portrait).
- The Balrog's `creatureid` is 2147483647, the highest the forest accepts; it has no row in the creatures table, so
  modules that look creatures up by id find nothing for it.
- Flee: charm cannot go below 0 (the column is unsigned; strict MariaDB refuses a negative value, 1.1.2 on MySQL
  stored 0 too).
- The second flee news line ("The city of %s was attacked...") had a `%s` with no argument (an `ArgumentCountError`
  in PHP 8); it now names the player's location.
- Settings are cast to numbers (`''` in arithmetic is a TypeError in PHP 8); the Balrog's stats, experience and gold
  are whole numbers (`round()` returns floats). The unused reads of the non-existent settings `aug`, `mxs`, `rdm` and
  of `httpget('page')` were removed.
- The win's "You gained N experience" line takes the number as an argument instead of interpolating it into the text.

## Limits on Resurrection
- **The player can now flee.** The forest's fight always offers Run (1 in 3 succeeds); the original had none. A
  successful flee ends the fight with no reward and no penalty (and the town is not said to be destroyed).
- **Death uses the forest's rules and news.** The original took all gold and 5% of experience and posted "died
  heroically trying to save the city"; now the forest takes all gold and the `forestexploss` setting's share of
  experience (10% by default) and posts its own line ("has been slain in the forest by Balrog" with a taunt). The
  original's "You lose N experience" line is replaced by the forest's.
- **The win page reads as a forest win**: after the module's lines it says "You have slain Balrog!" and "You receive 0
  total experience!" (the reward was already paid and shown by the module's own line).
- The Balrog gets none of the forest's usual creature adjustments (`buffbadguy`, `creatureencounter`), as in the
  original, which built it directly.
- Another module's `alter-gemchance` hook that runs after this one could change the gem chance back.

## Original
The unconverted module and its documentation: [`classic-lotgd/balrog.php`](../../classic-lotgd/balrog.php),
[`docs/modules/balrog.md`](../../docs/modules/balrog.md).
