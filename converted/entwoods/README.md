# Ent Grove

`entwoods.php` · **Category:** Forest Specials · **Version:** 2.0.2 · **Author:** John McNally, based on Trollbridge by Sneakabout

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event (weight 40) modelled on Sneakabout's Troll Bridge: the player finds a "No Trespassing" stone in an
ancient grove and may cross or go back to the village. Players above `mindk` dragon kills meet a hostile Ent. Elves are
let through, trolls are attacked at once, and everyone else can try an excuse, run (and maybe die) or fight. The Ent
("Arboral King of the Ents") is beaten when it is nearly felled; the reward is experience, and a loss is death.

## Installing on Resurrection
1. Unzip `entwoods.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `entwoods.php` in `modules/` and this README in `docs/entwoods/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `entwoods` 2.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'entwoods'` to `resurrection_bundled_modules()` and
   `'entwoods' => '2.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. It requires
   `raceelf` (bundled with
   Resurrection) to be installed.

## Settings
| Setting | Description | Default |
|---|---|---|
| likeelfs | Does the Ent like elves? | 1 |
| hatetrolls | Does the Ent attack trolls on sight? | 1 |
| mindk | Dragon kills a player must exceed to meet the Ent | 2 |

One player preference, shown only (not editable):

| Preference | Description | Default |
|---|---|---|
| encounter | The forest encounter id of the Ent fight the player is in (empty when none); set when the fight starts, cleared when it ends | (empty) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/entwoods/entwoods.zip>). Nothing else changed from the tested 2.0.
- Version 2.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 2.0.1.
- Added the entry guard; dropped the closing `?>`.
- **The fight is handed to the forest.** In 1.1.2 the event ran the fight itself (`battle.php` and `fightnav()` while
  `specialinc` was set, through its own `fight=entfight` / `fight=entfighting` links). Resurrection refuses that: its
  forest combat will not run while an event is pending, and it only continues stored fights of the forest's own shape.
  Now, wherever the Ent attacks:
  1. The event page ends the event and stores the Ent as an ordinary forest fight (type `forest`, a fresh encounter
     id, the original's name, weapon, level, attack and defense), after the forest's own check that the player may
     start a fight (alive, hitpoints above 0, no other fight stored). The stored fight is checked again with the
     forest's own reader; if either check fails, nothing is stored and the Ent "lumbers off into the grove" instead
     (new text).
  2. Where the Ent forces the fight (a troll crossing; a failed "I can't read!", "I love the woods!", "I didn't see any
     sign!" or woodpecker excuse), that same page stores the fight and its **Fight the Ent** link goes straight to the
     forest's fight page (`forest.php?op=fight`): Fight and Run buttons and specialty abilities, each round a POST on
     the forest's own route. Where the player picks **Fight the Ent** among the excuses, that link still leads to an
     event page (`fight=entfight`, with a new line "You raise your weapon...") that stores the fight and links to the
     fight page. Either way the first round is now the Fight button on the fight page (one more click than before).
  3. Starting the fight costs no forest turn, as in the original.
  4. **The early end.** The original ended the fight as a win when the Ent died *or* dropped below a quarter of the
     player's maximum hitpoints, checked after each round. The forest ends a fight only when the foe reaches 0, so the
     Ent's hitpoints are lowered by exactly that margin: original hitpoints (2.1 × max hitpoints) − ⌈max hitpoints / 4⌉
     + 1. The fight then ends after the same damage as before. The battle card shows the lowered number (e.g. 130
     instead of 147 at 70 max hitpoints).
  5. A win or a loss is settled by the forest (`forestvictory()` / `forestdefeat()`). The Ent carries 0 gold and 0
     experience; the module's own reward runs from the `battle-victory` hook, only for this fight (the preference must
     equal the fight's encounter id): the Ent pulls back, 2.5–7.5% of experience + 100, and the "grass and moss" patch
     to 1 hitpoint if needed, with the original's texts.
  6. A flawless win gives no extra turn (the original gave none): the fight carries the forest's `denyflawless` text.
     The forest's random gem on a win is suppressed through `alter-gemchance` (1 in 2147483647, the nearest the
     forest's roll allows to "never").
  7. The death text (Arboral crushes your bones, playful fairies take your gold) is the Ent's win line, shown by the
     forest's defeat page.
- The enemy's own `"type"=>"forest"` key is dropped (the forest sets the fight's type itself; other modules' forest
  hooks still see it as a forest fight, as the doc's Notes say they did).
- New hooks: `battle-victory`, `battle-defeat` (clears the preference), `alter-gemchance` (above), `newday` (clears a
  preference left by a fight that ended another way, e.g. a successful Run, unless that fight is still stored) and
  `creatureportrait` (the Ent's card shows the plant portrait).
- The Ent's `creatureid` is 2147483647, the highest the forest accepts; it has no row in the creatures table, so
  modules that look creatures up by id find nothing for it.
- "Run like the wind": the 10% experience loss and the halved hitpoints are whole numbers (no float-to-int
  deprecation; 1.1.2 on MySQL rounded the same way). The `mindk` setting is cast to an integer.

## Limits on Resurrection
- **Running from the fight.** The original's fight offered Run, but its link fell into the event's own "Run like the
  wind" page (the six Ents, 2 in 7 death) as well as `battle.php`'s flee. Now Run is the forest's: 1 in 3 succeeds,
  ending the fight with no reward and no penalty. "Run like the wind" on the excuses page is unchanged.
- **Death uses the forest's rules and news.** All gold and the `forestexploss` setting's share of experience (10% by
  default, the original's fixed 10%) are lost, and the news line is the forest's ("has been slain in the forest by
  Arboral King of the Ents" with a taunt), not the original's "broken body ... found next to a NO TRESSPASSING sign".
  The original's "You have died! You lose 10% of your experience" line is replaced by the forest's.
- **The win page reads as a forest win**: after the module's lines it says "You have slain Arboral King of the Ents!"
  and "You receive 0 total experience!" (the module's reward is shown by its own line).
- In the original, the Ent still attacked in the round it fell below the threshold (and the module then called it a
  win, patching the player to 1 hitpoint); now the Ent is down at that point and does not strike back that round. The
  original could also surprise the player on its first round (its fight page had no `op=fight`); the forest's fight
  page does not.
- In 1.1.2 an early win left the fight stored, so the next forest visit could continue it; that no longer happens.
- The Ent gets none of the forest's usual creature adjustments (`buffbadguy`, `creatureencounter`), as in the
  original.
- Race checks still use the literal names `Elf`, `Troll` and `Dwarf` (Resurrection bundles all three races).
- Another module's `alter-gemchance` hook that runs after this one could change the gem chance back.

## Original
The unconverted module and its documentation: [`classic-lotgd/entwoods.php`](../../classic-lotgd/entwoods.php),
[`docs/modules/entwoods.md`](../../docs/modules/entwoods.md).
