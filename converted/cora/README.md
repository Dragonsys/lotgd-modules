# Cora in the Forest

`cora.php` · **Category:** Forest Specials · **Version:** 2.0.2 · **Author:** Nightborn

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A joke forest event (weight 100): the player finds Cora (a ranting woman; the name is a setting) stuck in a tree and
can climb up with earmuffs and watch, pelt her with admin quotes, fight her, or walk away. Each choice has random
results: hitpoints, charm, gold, forest fights or experience gained or lost, or a 30-round buff or debuff. The fight is
against a foe one level above the player ("little Cora" below level 5, "mighty Cora" above level 9); a win gives
`fightexp` percent more experience and a news line, a loss is death in the forest. The text was translated from German.

## Installing on Resurrection
1. Unzip `cora.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `cora.php` in
   `modules/` and this README in `docs/cora/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `cora` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'cora'` to `resurrection_bundled_modules()` and
   `'cora' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| loss | Experience lost (percent, 1-20) from the bad admin-quote result | 5 |
| fightexp | Experience gained (percent, 1-20) for beating Cora | 8 |
| coraname | Cora's name (colour codes allowed; the texts treat her as female) | Cora |

One player preference, shown only (not editable):

| Preference | Description | Default |
|---|---|---|
| encounter | The forest encounter id of the Cora fight the player is in (empty when none); set when the fight starts, cleared when it ends | (empty) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/cora/cora.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 2.0.1.
- Added the entry guard; dropped the closing `?>`.
- Translated every player-visible text (outputs, nav labels, the news lines, the buff names and messages, the foe's
  names and weapons) and the settings' labels from German into plain English, keeping the meaning, tone and colour
  codes. The module name "Cora im Wald" is now "Cora in the Forest"; the buffs are now "Cora's Whining" ("Gejammer")
  and "Elation" ("Hochgefühl"); the foe is "little Cora" / "mighty Cora" with "Mega Spam", "Baby Spam" or
  "Killer Spam from the 7 Hells". The setting label "Fight experience gained/lost" now says "gained", since the loss
  is now the forest's own (below). The file is saved as UTF-8 (the original was Latin-1); two commented-out German
  lines stay as they were. Setting keys and the op values in the links (`climb`, `chance`, `prefight`, `walk`) are
  unchanged.
- **The fight is handed to the forest** (the brief's pattern 9c, as in the converted `rabidwerewolf`). In 1.1.2 the
  event ran the fight itself inside the event (`battle.php` and `fightnav()` while `specialinc` was set). Resurrection
  refuses that. Now "Give her a beating" shows the "You want to find out..." line, ends the event and stores Cora as an
  ordinary forest fight (type `forest`, a fresh encounter id, the original's name, weapon, level, attack, defense and
  hitpoints), after the forest's own check that the player may start a fight. The stored fight is checked again with
  the forest's reader; if either check fails nothing is stored, and Cora wriggles free and vanishes instead, with
  "Return to the forest". On success the page has one link, **Fight Cora** (her name as shown), to
  `forest.php?op=fight`, where the forest runs every round (one more click than the original, whose click ran the
  first round at once). Starting the fight costs no forest turn, as before.
- Win (hook `battle-victory`, only for this fight: the preference must equal the fight's encounter id): the original's
  "...Cora dies by your hand" line, its news line ("survived an encounter with Cora! Congratulations!") and `fightexp`
  percent more experience (rounded to a whole number). Cora carries 0 gold and 0 experience, so the forest pays nothing
  of its own (the page then reads "You have slain Cora!" and "You receive 0 total experience!"). The forest's random
  gem is suppressed through `alter-gemchance` (1 in 2147483647, the nearest the roll allows to "never"), and a flawless
  win gives no extra turn (the fight carries the forest's `denyflawless` text instead), as the original gave neither.
- The original's victory text "Du erhältst N Prozent an Erfahrung!" never showed (it tested `$exploss` before setting
  it, doc Notes), and on PHP 8 that undefined variable is a fatal warning. The experience is now worked out first and
  the line shows when the gain is above 0.
- Loss: the forest's defeat (below). The original's death line is Cora's win line, shown by the forest's defeat page
  ("You are dead, killed by Cora."). Its own news line, experience and gold loss, debug log line and "Back to the
  Shades" nav are dropped, since the forest's defeat does each of these itself (the player would otherwise pay twice).
- New hooks: `battle-victory`, `battle-defeat` (clears the preference), `alter-gemchance` (above), `newday` (clears a
  preference left by a fight that ended another way, e.g. a successful Run, unless that fight is still stored) and
  `creatureportrait` (Cora's card shows the humanoid portrait). New view-only preference `encounter`.
- Cora's `creatureid` is 2147483647, the highest the forest accepts; no real creature has it, so modules that look
  creatures up by id find nothing. Her level, attack, defense and hitpoints are whole numbers (`e_rand()` and
  `round()` gave floats); hitpoints are at least 1.
- The developer-only "Flee to the village" nav during the fight is gone (the forest's fight page has only the fight's
  forms).
- Buffs: dropped `"minioncount"=>1` from both. Neither has minion damage, so on 1.1.2 it did nothing; on Resurrection
  a minion buff without `effectmsg`/`effectnodmgmsg` is a fatal warning in the forest and is refused by training and
  PvP. The rest of each buff (name, 30 rounds, attack and defense x0.8 or x1.2, messages, schema) is unchanged.
- Numbers cast to whole numbers where a float reached hitpoints, turns, gold or experience (PHP 8 deprecations): the
  fall and stumble damage, the turn loss, the purse's gold, the walk-away gold and the experience loss (rounded, as
  1.1.2's MySQL stored it). The `loss` and `fightexp` settings are read as numbers and the name as text.
- Charm, forest fights and experience are reduced only down to 0 (unsigned columns; strict MariaDB refuses a negative
  value): the thorn bush charm loss and the rescue turn loss are capped.
- The unused `$from` variable is gone.

## Limits on Resurrection
- **The player can now flee.** The forest's fight always offers Run (1 in 3 succeeds, no reward or penalty); the
  original allowed no fleeing (`fightnav()` without flee).
- **Death uses the forest's rules and news.** The loss is all gold and the `forestexploss` setting's percent of
  experience (10% by default) instead of the original's `fightexp` percent (8% by default) and all gold; the news line
  is the forest's ("has been slain in the forest by Cora" with a taunt), not the original's "a gruesome sight". The
  dead get the forest's "Daily news" nav and the Shades as usual.
- The win page reads as a forest win: after Cora's lines it says "You have slain Cora!" and "You receive 0 total
  experience!" (the `fightexp` gain is paid by the hook just before).
- Cora gets none of the forest's usual creature adjustments (`buffbadguy`, `creatureencounter`), as in the original,
  which built her directly.
- The purse result ("she's dropped her purse") still has no `break`, so it also gives the "beaming smile" charm result
  that follows it (doc Notes). It throws nothing, so it was kept as the original's behaviour.
- The buff names and messages contain Cora's name directly (as in the original, noted in its code), so the
  translation tool sees a different text for each name.
- Another module's `alter-gemchance` hook that runs after this one could change the gem chance back.

## Original
The unconverted module and its documentation: [`classic-lotgd/cora.php`](../../classic-lotgd/cora.php),
[`docs/modules/cora.md`](../../docs/modules/cora.md).
