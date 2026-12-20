# Mad Shepherd

`madshepherd.php` · **Category:** Forest Specials · **Version:** 2.0.2 · **Author:** Nevhiliel aka Harthas

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event (weight 60, no daily limit) in which the player meets a stray sheep. Leaving ends the event; taking a
look brings out its furious shepherd, and the player must fight him: level 13, 1.5 times the player's maximum
hitpoints, 1.1 times their attack and 0.9 times their defense. A win pays 10% of the player's experience (at least 50)
and a choice of a bag of gold, some gems, or a chest holding a Shepherd's Cloak (armor) or a Shepherd's Hook (weapon),
both worth 13000 with power 17. A loss is death in the forest.

## Installing on Resurrection
1. Unzip `madshepherd.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `madshepherd.php` in `modules/` and this README in `docs/madshepherd/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `madshepherd` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'madshepherd'` to `resurrection_bundled_modules()` and
   `'madshepherd' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| goldmin | The minimum amount of gold to gain at victory | 5000 |
| goldmax | The maximum amount of gold to gain at victory | 15000 |
| gemsmin | The minimum amount of gems to gain at victory | 2 |
| gemsmax | The maximum amount of gems to gain at victory | 5 |

One player preference, shown only (not editable):

| Preference | Description | Default |
|---|---|---|
| encounter | The forest encounter id of the shepherd fight the player is in (empty when none); set when the fight starts, cleared when it ends | (empty) |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/madshepherd/madshepherd.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 2.0.1.
- Added the entry guard; dropped the closing `?>`.
- The `` `9 `` colour code on the victory text ("Some `9gems") is not a colour in 1.1.2 or Resurrection and printed as
  text; it is now `` `! `` (light blue).
- **The fight is handed to the forest.** In 1.1.2 the event ran the fight itself, inside the event (`battle.php` and
  `fightnav()` while `specialinc` was set, with its own creature type `madshepherd`). Resurrection refuses that: its
  forest combat will not run while an event is pending, and it only continues stored fights of the forest's own
  shape. Now, when the player takes a look:
  1. The same page ends the event and stores the shepherd as an ordinary forest fight (type `forest`, a fresh
     encounter id, the original's name, weapon, level 13, attack, defense and hitpoints), after the forest's own check
     that the player may start a fight (alive, hitpoints above 0, no other fight stored). The stored fight is checked
     again with the forest's own reader before the page goes on; if either check fails, nothing is stored and the
     event ends instead (new line: the sheep runs off and the shepherd hurries after it).
  2. The player gets one link, **Into Battle**, to the forest's fight page (`forest.php?op=fight`), which shows the
     shepherd with the normal Fight and Run buttons (and specialty abilities). From there it is a normal forest fight:
     each round is a POST on the forest's own route.
  3. Starting the fight costs no forest turn, as in the original (events never spent one).
  4. A win or a loss is settled by the forest (`forestvictory()` / `forestdefeat()`). The shepherd carries 0 gold and
     0 experience. The module's own win runs from the `battle-victory` hook, only for this fight (the preference must
     equal the fight's encounter id): it adds the original's 10% of experience (at least 50; computed at the win, as
     before), prints the original's victory text, adds the original's "won" news line and offers the original's three
     choices (Take the gold, Take the gems, Open the chest). To do that, the hook sets the event pending again
     (`specialinc` = `module:madshepherd`) so the forest adds no navs of its own and the chosen link
     (`forest.php?op=takegold` and so on) runs the event's next page, as in the original. This continuation is read
     from Resurrection's code, not tested.
  5. A flawless win gives no extra turn (the original gave none): the fight carries the forest's own `denyflawless`
     text instead. The forest's random gem on a win is suppressed through `alter-gemchance` (the chance becomes
     1 in 2147483647, the nearest the forest's roll allows to "never").
  6. The death line ("With a last strike of his wooden hook...") is the shepherd's win line, shown by the forest's
     defeat page; the rest of the defeat is the forest's (see Limits).
- The original's `op=initializebadguy` step ("Into Battle" stored the shepherd and ran the first round at once) is
  gone: "Into Battle" now opens the fight page, and the first round is the Fight button there (one more click).
- New hooks: `battle-victory`, `battle-defeat` (clears the preference), `alter-gemchance` (above), `newday` (clears a
  preference left by a fight that ended another way, e.g. a successful Run, unless that fight is still stored) and
  `creatureportrait` (the shepherd's card shows the humanoid portrait).
- The shepherd's `creatureid` is 2147483647, the highest the forest accepts. It has no row in the creatures table; no
  real creature has that id, so modules that look creatures up by id (drops, bestiaries) find nothing for it.
- Hitpoints, attack and defense of the shepherd and the experience reward are whole numbers (`round()` returned
  floats); the shepherd has at least 1 hitpoint.
- **The chest works** (listed as broken in the doc's Notes). "Take it" linked to `forest.php??op=takethingy...` (a
  doubled `?`), so `op` was never read and the event restarted with `specialinc` still set, letting the player fight
  again and take another reward; it now links to `op=takethingy`. "Leave it" had an empty link (not clickable); it now
  links to a new `op=leavethingy` page with one new line ("You close the chest again and leave it where it is.") that
  ends the event.
- Taking the chest's item: the `thingy` value is read as 0 or 1 only (anything else is the cloak), so no undefined
  array key; attack/defense minus the old weapon/armor bonus is kept at 0 or more (unsigned columns).
- The gold and gem settings are cast to integers before `e_rand()`; gold and gems after the reward are kept at 0 or
  more (unsigned columns, in case a setting is negative).
- Removed a stray `;` after the hook's name and the unused `$battle`/`$badguy` variables.

## Limits on Resurrection
- **The player can now flee.** The forest's fight always offers Run (1 in 3 succeeds); the original had no Run. A
  successful flee ends the fight with no reward and no penalty, and the event is over.
- **Death uses the forest's rules and news.** The player loses all gold on hand (as before) and the `forestexploss`
  setting's share of experience (10% by default; the original took 15%). The news line is the forest's ("has been
  slain in the forest by Mad Shepherd" with a taunt), not the original's "fought a mad shepherd... and lost". The
  original's "You lose 15% of your experience" text is replaced by the forest's own lines. The original's debuglog
  line for the lost gold is replaced by the forest's.
- **The win page reads as a forest win**: after the shepherd's text it says "You have slain Mad Shepherd!" and
  "You receive 0 total experience!" (the module's experience is added by the hook and named in its own text above).
  The forest also raises hitpoints to 1 if the player ends the fight at 0 or less, as for any forest win.
- The shepherd gets none of the forest's usual creature adjustments (`buffbadguy`, `creatureencounter`), as in the
  original, which built him directly.
- Another module's `alter-gemchance` hook that runs after this one could change the gem chance back.
- After a win the event is pending again until a reward is chosen; only the three links are allowed navigation then,
  as in the original. Read from the code, not tested.

## Original
The unconverted module and its documentation: [`classic-lotgd/madshepherd.php`](../../classic-lotgd/madshepherd.php),
[`docs/modules/madshepherd.md`](../../docs/modules/madshepherd.md).
