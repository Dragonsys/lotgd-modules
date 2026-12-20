# Rabid Werewolf

`rabidwerewolf.php` · **Category:** Forest Specials · **Version:** 2.0.2 · **Author:** Enhas, based on tatmonster by Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event (weight 75) in which a rabid werewolf catches the player's scent. A player of the Werewolf race is left
alone and finds a gem. Anyone else must fight it: it has the player's level, 90% of their maximum hitpoints, 110% of
their attack and 85% of their defense. A win pays 5% of the player's experience (at least 50) and, with the
`racewerewolf` module, a 50% chance of a bite that lets the player become a werewolf; a loss is death in the forest.

## Installing on Resurrection
1. Unzip `rabidwerewolf.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `rabidwerewolf.php` in `modules/` and this README in `docs/rabidwerewolf/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `rabidwerewolf` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'rabidwerewolf'` to `resurrection_bundled_modules()` and
   `'rabidwerewolf' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
No settings. One player preference, shown only (not editable):

| Preference | Description | Default |
|---|---|---|
| encounter | The forest encounter id of the werewolf fight the player is in (empty when none); set when the fight starts, cleared when it ends | (empty) |

## Changes from the original
- Version raised from 1.03 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rabidwerewolf/rabidwerewolf.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 2.0.1.
- Added the entry guard; dropped the closing `?>`.
- **The fight is handed to the forest.** In 1.1.2 the event ran the fight itself, inside the event (`battle.php` and
  `fightnav()` while `specialinc` was set, with its own creature type `rabidwerewolf`). Resurrection refuses that: its
  forest combat will not run while an event is pending, and it only continues stored fights of the forest's own
  shape. Now, when the werewolf attacks:
  1. The event page ends the event and stores the werewolf as an ordinary forest fight (type `forest`, a fresh
     encounter id, the original's name, weapon, level, attack, defense and hitpoints), after the forest's own check
     that the player may start a fight (alive, hitpoints above 0, no other fight stored). The stored fight is checked
     again with the forest's own reader before the page goes on; if either check fails, nothing is stored and the
     werewolf runs off ("startled by a noise") instead.
  2. The player gets one link, **Fight the Werewolf**, to the forest's fight page (`forest.php?op=fight`), which shows
     the werewolf with the normal Fight and Run buttons (and specialty abilities). From there it is a normal forest
     fight: each round is a POST on the forest's own route.
  3. Starting the fight costs no forest turn, as in the original (events never spent one).
  4. A win or a loss is settled by the forest (`forestvictory()` / `forestdefeat()`). The werewolf carries 0 gold and,
     as its experience, the original's reward (5% of the player's experience when the fight starts, at least 50), so
     the forest pays exactly that. The module's own extras run from the `battle-victory` hook, only for this fight
     (the preference must equal the fight's encounter id): the "gravely injured" text, the 50% `racewerewolf` bite and
     the closing line.
  5. A flawless win gives no extra turn (the original gave none): the fight carries the forest's own `denyflawless`
     text instead. The forest's random gem on a win is suppressed through `alter-gemchance` (the chance becomes
     1 in 2147483647, the nearest the forest's roll allows to "never").
  6. The death text ("With one last bite...") is the werewolf's win line, shown by the forest's defeat page.
- Starting the fight from the first event page: the original needed a click on "Fight the Werewolf" that ran the first
  round at once; now that click opens the fight page and the first round is the Fight button there (one more click).
  The old `op=pre` step is gone.
- New hooks: `battle-victory`, `battle-defeat` (clears the preference), `alter-gemchance` (above), `newday` (clears a
  preference left by a fight that ended another way, e.g. a successful Run, unless that fight is still stored) and
  `creatureportrait` (the werewolf's card shows the beast portrait).
- The werewolf's `creatureid` is 2147483647, the highest the forest accepts. It has no row in the creatures table; no
  real creature has that id, so modules that look creatures up by id (drops, bestiaries) find nothing for it.
- `get_module_pref("cantransform","racewerewolf")` is cast to an integer; the original read an undefined `$cancan`
  only when `racewerewolf` was off (short-circuited, but now initialised).
- Hitpoints, attack and defense of the werewolf are whole numbers (`round()` returned floats).

## Limits on Resurrection
- **The player can now flee.** The forest's fight always offers Run (1 in 3 succeeds); the original had no Run. A
  successful flee ends the fight with no reward and no penalty.
- **Death uses the forest's rules and news.** The loss of all gold and of experience is the forest's: the
  `forestexploss` setting (10% by default, as the original's fixed 10%). The news line is the forest's ("has been
  slain in the forest by Rabid Werewolf" with a taunt), not the original's "ripped apart and eaten". The original's
  "You lose 10% of your experience" text is the forest's equivalent.
- **The win page reads as a forest win**: after the werewolf's lines it says "You have slain Rabid Werewolf!" and
  "You receive N total experience!" (the original said it limps away, and "You have gained N experience").
- The experience reward is computed when the fight starts, not when it ends (the same amount: experience does not
  change during a forest fight).
- The werewolf gets none of the forest's usual creature adjustments (`buffbadguy`, `creatureencounter`), as in the
  original, which built it directly.
- `racewerewolf` is not part of Resurrection; without it the bite never happens (as in 1.1.2 without that module).
- Another module's `alter-gemchance` hook that runs after this one could change the gem chance back.

## Original
The unconverted module and its documentation: [`classic-lotgd/rabidwerewolf.php`](../../classic-lotgd/rabidwerewolf.php),
[`docs/modules/rabidwerewolf.md`](../../docs/modules/rabidwerewolf.md).
