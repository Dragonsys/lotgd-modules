# Spelling Bee

`spellingbee.php` · **Category:** Forest Specials · **Version:** 4.0.2 · **Author:** DaveS

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A humorous once-a-day forest event: the player stumbles onto a stage and must spell three words correctly to win a
spelling bee hosted by the snobbish Professor Riah, PhD, a bee. Each question picks one of four words and offers four
spellings. Three right answers win level x 50 + 200 gold, 2 forest fights and a news line; a wrong answer costs a
forest fight. Instead, the player may walk away or attack the bee: beating it gives experience, 1 gold, a short
attack buff and costs a forest fight; losing kills the player. Every ending tells one of four animal jokes.

## Installing on Resurrection
1. Unzip `spellingbee.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `spellingbee.php` in `modules/`, the `spellingbee/` folder in `modules/` and this README in `docs/spellingbee/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `spellingbee` 4.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'spellingbee'` to `resurrection_bundled_modules()` and
   `'spellingbee' => '4.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| expmin | Experience for the bee: level x minimum | string (number) | 25 |
| expmax | Experience for the bee: level x maximum | string (number) | 50 |
| annualnumb | How many people have won the spelling bee | int | 0 |

| Preference | Description | Type | Default |
|---|---|---|---|
| spellbee | Participated in the Spelling Bee this new day (reset each new day) | bool | 0 |
| stage | The question the player is on (1-3; 0 when no contest is running); shown only | viewonly | (empty) |
| answer | The position (1-4) of the right spelling of the open question, kept on the server; shown only | viewonly | (empty) |
| encounter | The forest encounter id of the bee fight the player is in (empty when none); shown only | viewonly | (empty) |

## Changes from the original
- Version raised from 3.12 to 4.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 4.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/spellingbee/spellingbee.zip>). Nothing else changed from the tested 4.0.
- Version 4.0.2 fixes the battle card: the `creatureportrait` hook now also requires that the stored fight is this module's own (the stored fight holds this module's encounter id), as the `newday` hook already does. The preference alone stays set after a successful Run until the next new day, so another module's special fight (creature id 2147483647) showed this module's picture. Nothing else changed from 4.0.1.
- Added the entry guard to both PHP files; dropped the closing `?>` at the end of each.
- **The pages are steps of the forest event.** In 1.1.2 the event's first page linked to the module's own
  `runmodule.php` pages, which changed gold, turns and settings on GET requests (Resurrection requires a POST for
  those) and ran the bee fight there. Continue, the questions, the answers, the attack and the joke are now steps of
  the forest event (`forest.php?op=continue`, `op=question1`, `op=answer`, `op=attack`, `op=leavebee`, with
  `specialinc` kept between them), which may use GET links as the bundled events do. The support file
  `spellingbee/spellingbee.php` now holds these steps as functions (`spellingbee_page()` and helpers), loaded by
  `spellingbee_runevent()`. The texts and odds are unchanged. `spellingbee_run()` now only shows a link back to the
  forest.
- **Answers cannot be read from the links.** The original's answer links were fixed codes (the right answer to
  question 1 always used `op=jj86bfea`; the doc's Notes). Now each question shows its four spellings in a shuffled
  order (shuffled with the game's `e_rand()`), and the links carry only the question number and the position picked
  (`op=answer&q=2&pick=3`). The position of the right spelling is kept on the server in the `answer` preference and
  the question number in `stage`; a pick counts only for the open question. A reload of an old question link shows
  the current round again with a fresh word; a reload after the contest ended (won, lost, left for a fight) shows an
  empty stage and ends the event, so neither the prize nor the penalty can be taken twice.
- The words, questions and spellings are unchanged, but the choices are numbered in the shuffled order ("N) word")
  instead of the original's fixed order.
- **Event chance.** The forest event chance was computed (`require_once(...); return spellingbee_chance();`), which
  Resurrection refuses at runtime. The event is now registered with the plain chance `"return 100;"`, and a new
  `collect-events` hook gives it, on every draw, the chance `spellingbee_chance()` gave in 1.1.2 (100, or 0 once met
  today). It then shares the draw out among the events again exactly as the game's `module_collect_events()` does.
  An event the game has blocked stays at 0.
- **The bee fight is handed to the forest** (Resurrection refuses a fight inside an event):
  1. "Smoosh the Snobbish Bee!" (from the rules or any question) ends the contest and the event and stores the
     Spelling Bee as an ordinary forest fight (level - 1, at least 1; 1.2 x the player's attack, 0.9 x defense,
     maximum hitpoints; rounded to whole numbers), after the forest's own check that the player may start a fight;
     the stored fight is checked again with the forest's reader. If either check fails, nothing is stored and the bee
     buzzes off (the event ends).
  2. That page has one link, **Smoosh the Spelling Bee**, to the forest's fight page (`forest.php?op=fight`). This is
     one more click than the original.
  3. **Win** (`battle-victory` hook, only for this fight: the `encounter` preference must equal the fight's id): the
     original's misspelled texts, level x random(`expmin`..`expmax`) + dragon kills x 4 experience, 1 gold, the
     "Speling Powre" buff, one forest fight lost and the news line. The bee carries 0 gold and 0 experience, so the
     page also says "You have slain Spelling Bee!" and "You receive 0 total experience!". The hook then sets
     `specialinc` back to this event and adds **Continue** (`forest.php?op=leavebee`) for the joke, as the original's
     Continue did; the forest adds no links of its own while an event is pending.
  4. A flawless win gives no extra turn (`denyflawless`), and the forest's random gem on a win is suppressed through
     `alter-gemchance` (1 in 2147483647).
  5. **Loss** (`battle-defeat` hook): only clears the preference; the forest kills the player. The original's "Oh No!
     You're allergic to bee stings" line is the bee's win line, shown by the forest's defeat page.
  6. The original's `op=fight`/`op=run` handling, `fightnav()` and the enemy's `"type"=>"spelingbee"` key are gone.
- The buff check read `$session['bufflist']['spellingbee']` without checking it exists (PHP 8 warning, fatal here);
  it now uses `isset()`.
- Forest fights lost (wrong answer, the bee's stinger) are taken only when the player has one (turns is unsigned; the
  doc's Notes said they could go to -1).
- The "lost to a Chicken" news line put the player's name into the format string; it is now a `%s` argument.
- The winner count's ordinal suffix uses whole numbers (a float array key is a PHP 8 deprecation); the counter is
  read and raised with the module named.
- The stray Windows-1252 apostrophe in "You've" (byte 0x92) is a plain apostrophe.
- Settings and prefs are cast to integers and name the module; `op` is read as text; the first page also answers
  `op=search`; an unknown step ends the event.
- New hooks: `collect-events`, `battle-victory`, `battle-defeat`, `alter-gemchance`, `creatureportrait` (beast
  portrait). `newday` also clears an `encounter` left by a fight that ended another way (a successful Run). New
  view-only preferences `stage`, `answer` and `encounter`.

## Limits on Resurrection
- **Death uses the forest's rules and news.** All gold on hand is lost (as in the original) and the `forestexploss`
  setting's percent of experience (10% by default, the original's fixed 10%). The news line is the forest's ("has
  been slain in the forest by Spelling Bee" with a taunt), not "was schooled by the Spelling Bee and was slain!".
- **The player can now flee the bee.** The forest's fight always offers Run (1 in 3 succeeds, no reward and no
  penalty); the original's fight had no Run link.
- **The win page reads as a forest win** (above), and the forest raises the player to at least 1 hitpoint. The
  Continue to the joke after a won fight is read from the game's code (as converted Duel of Honor does) and needs a
  live check.
- As in the original (the doc's Notes), the winner count's ordinal suffix is off for some numbers (e.g. 111-113).
- The event chance shown in the module's event list is the registered 100; the chance actually used is set by the
  `collect-events` hook.
- Another module's `alter-gemchance` or `collect-events` hook that runs after this one could change the gem chance or
  the event chances back.

## Original
The unconverted module and its documentation: [`classic-lotgd/spellingbee.php`](../../classic-lotgd/spellingbee.php),
[`classic-lotgd/spellingbee/`](../../classic-lotgd/spellingbee/), [`docs/modules/spellingbee.md`](../../docs/modules/spellingbee.md).
