# Ferryman

`ferryman.php` · **Category:** Forest Specials · **Version:** 2.0.2 · **Author:** Ben Wong, based on a concept by Ken Stephens

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: a hooded ferryman offers to take the player across a river. The player can pay `ferrycost` gold,
board without paying (he then demands `highferrycost` from a player who carries that much), or leave. Paying makes the
good outcomes more likely. The crossing can be uneventful or give a defense buff, a pouch of gold or gems, or a forest
fight; it can also throw the player overboard (swim or climb, `drownchance`% to drown), hypnotise them (lose some gold,
gems or hitpoints), carry them across the Styx to the dead (with favor), strike them with his pole, or attack them in
a fight to the death.

## Installing on Resurrection
1. Unzip `ferryman.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `ferryman.php` in `modules/` and this README in `docs/ferryman/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `ferryman` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'ferryman'` to `resurrection_bundled_modules()` and
   `'ferryman' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| ferrycost | Cost in gold of passage on the ferry | 25 |
| highferrycost | Inflated cost of passage on the ferry | 100 |
| drownchance | Percent chance of drowning when the player goes overboard | 30 |
| gaingemchance | Percent chance of a gem reward instead of gold | 25 |
| losegoldpercent | Percent of gold on hand lost when hypnotised | 5 |
| losegemamount | Most gems lost when hypnotised | 5 |
| losehppercent | Percent of hitpoints lost when hypnotised | 20 |
| maxfavorgain | Most favor gained when the death overlord greets them | 15 |
| maxfflost | Most forest fights lost when the ferryman is killed | 5 |

| Player preference | Description | Default |
|---|---|---|
| paidferry | Did the player pay for passage on the ferry | No |
| encounter | The forest encounter id of the ferryman fight the player is in (empty when none); shown only | (empty) |

## Changes from the original
- Version raised from 1.2 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/ferryman/ferryman.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 2.0.1.
- Added the entry guard; removed the closing `?>` and the unused `require_once("lib/fightnav.php")`.
- Removed the `<br>` from the author (it is shown escaped).
- The `maxfavorgain` label named the death overlord with his colour codes (`%s`0`), which a setting label must not
  hold; it now says "the death overlord".
- **The fight is handed to the forest.** In 1.1.2 the "fight the ferryman" outcome ran the fight inside the event
  (`battle.php` and `fightnav()` while `specialinc` was set, with its own creature type `ferryman`). Resurrection
  refuses that. Now:
  1. "Duck and Fight" (or "Fight" after trying to run) opens a page that ends the event and stores the ferryman as an
     ordinary forest fight (type `forest`, a fresh encounter id; the original's name, weapon, level + 2, the player's
     attack, defense and maximum hitpoints), after the forest's own check that the player may start a fight. The
     stored fight is checked again with the forest's reader; if either check fails, nothing is stored and the
     ferryman's swing misses and he poles on to the shore (the event ends).
  2. That page has one link, **Fight the Ferryman**, to the forest's fight page (`forest.php?op=fight`). From there it
     is a normal forest fight: Fight and Run buttons, specialty skills, each round a POST on the forest's route. This
     is one more click than the original, whose "Duck and Fight" ran the first round at once.
  3. Starting the fight costs no forest turn, as in the original.
  4. The ferryman carries 0 gold and 0 experience, as the original paid neither. The win is settled by the forest
     (`forestvictory()`), so the page adds "You have slain The Ferryman!" and "You receive 0 total experience!". The
     module's own win runs from the `battle-victory` hook, only for this fight (the `encounter` preference must equal
     the fight's id): the "shimmers and disappears" and drifting texts, and the loss of up to `maxfflost` forest
     fights.
  5. A flawless win gives no extra turn (the fight carries the forest's `denyflawless` text). The forest's random gem
     on a win is suppressed through `alter-gemchance` (1 in 2147483647, the nearest the forest's roll allows to
     "never").
  6. The death text ("You have been killed by the Ferryman! ... haunting laughter") is the ferryman's win line, shown
     by the forest's defeat page.
- The original's in-event `op=fight` and `op=run` cases and `ferryman_fight()` are gone (the forest runs the fight).
- New hooks: `battle-victory`, `battle-defeat` (clears the preference), `alter-gemchance` (above), `newday` (clears a
  preference left by a fight that ended another way, e.g. a successful Run, unless that fight is still stored) and
  `creatureportrait` (the ferryman's card shows the humanoid portrait). New view-only preference `encounter`.
- The ferryman's `creatureid` is 2147483647, the highest the forest accepts; no real creature has it. His hitpoints are
  at least 1 and whole numbers. The original's `didsurprise` enemy key is not accepted by the forest and is dropped.
- Settings are cast to integers (they are text; `''` in arithmetic is a TypeError on PHP 8), and the random amounts,
  the gold and hitpoint losses and the buff's rounds to integers (`round()` and `e_rand()` can return floats).
- Gold paid to the ferryman and gold and gems lost are kept at 0 or more (unsigned columns).

## Limits on Resurrection
- **The player can now flee the ferryman.** The forest's fight always offers Run (1 in 3 succeeds, no reward and no
  penalty); the original refused every Run ("nowhere to run").
- **The player no longer always strikes first.** The original's `didsurprise` flag skipped the surprise roll. On
  Resurrection the first round is the player's own Fight press, as in every handed-over forest fight; the forest does
  not roll surprise for it either, but both sides strike each round as usual.
- **Death in the fight uses the forest's rules and news.** The player loses all gold (as before) and the
  `forestexploss` setting's percent of experience (10% by default; the original took none). The news line is the
  forest's ("has been slain in the forest by The Ferryman" with a taunt), not "was last seen aboard a small boat"; the
  other deaths in this event (drowning, the pole strike, the Styx) keep the original's news line.
- **The win page reads as a forest win** (above), and the forest raises the player to at least 1 hitpoint, as the
  original's "river weed" text did.
- The ferryman gets none of the forest's usual creature adjustments (`buffbadguy`, `creatureencounter`), as in the
  original, which built him directly.
- Another module's `alter-gemchance` hook that runs after this one could change the gem chance back.

## Original
The unconverted module and its documentation: [`classic-lotgd/ferryman.php`](../../classic-lotgd/ferryman.php),
[`docs/modules/ferryman.md`](../../docs/modules/ferryman.md).
