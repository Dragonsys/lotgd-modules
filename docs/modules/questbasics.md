# Quest Basic Installation

`classic-lotgd/questbasics.php` · **Category:** Quest · **Version:** 1.0 · **Author:** XChrisX (Christian Rutsch)
**Requires:** None (needs `lib/quests.php` from the same pack; reads a `wayofthehero` pref that is not in this repo)
**Source:** questpack.zip from the Wayback Machine copy (captured 2007-02-06) of www.lotgd.de/downloads/questpack.zip

## Summary
The base of the XChrisX quest pack. It creates the two quest tables, keeps each player's quest points and quest counts, adds a "Mysterious Hut" to every village where quest points are meant to be spent, and shows a player's current quest and completed quests in their bio. The functions every quest module calls (start, advance and end a quest, pay the reward, check who may take it) are in `lib/quests.php`. The pack has no quest-hut shop of its own, so the hut has nothing to buy until another module adds it.

## Resurrection compatibility
**Not started.** Would need a complete rewrite: the shared code runs `eval()` on a setting, builds SQL from plain strings, uses tables without the table prefix and uses PHP 8-fatal syntax.

## What it does
- **Pack contents:** `questbasics.php`, `questbook.php` and `quest_littlegirl.php` (modules folder) and `lib/quests.php` (game `lib` folder). The readme says to copy `quests.php` to the lib folder, the other files to the modules folder, and to activate `questbasics` first because it creates the tables.
- **Mysterious Hut:** the `village` hook adds a "Mysterious Hut" nav under the village's fightnav heading, in every village (no location setting). A player who has never received a quest point is turned away ("you were not welcome"). A player with a point total above zero (spent points are not subtracted for this check) is let in, is told how many points they have received and how many are available, and sees a "Use Points" nav heading followed by whatever other modules add through the `questhut` hook. The "Questpoints Description" page lists the lines other modules add through `questhutpointsdesc`, or says nothing is on offer yet. Nothing in the pack uses either hook; the readme says the author planned to write the hut's rewards himself. Among the modules in this repo, `qpconversion` and `ostrichlodge` use them.
- **Bio:** while a quest is running, the bio says the player is on a quest and shows the quest's title (the `quests` row with station 0). The bio stat "Completed Quests" shows the player's `questscompleted`.
- **Quest stations:** each quest module writes its own rows into `quests` when it installs: station 0 is the quest's title, 1 and up are the steps and −1 (completed) and −2 (failed) are the two endings. `questlog` records each station a player reaches. Ending a quest replaces that player's log rows for the quest with a single "−1" row.
- **`lib/quests.php` functions:**
  - `start_quest($q)` sets the "quest in progress" prefs, starts the quest module's `queststation` at 1 and logs it.
  - `advance_quest($q, $station = next)` moves to the next (or given) station and logs it.
  - `end_quest($q, $receivereward = true)` clears the "in progress" prefs, sets the quest's station to −1, adds one to `questscompleted`, pays the reward and rewrites the log.
  - `end_quest_failure($q)` clears "in progress", sets station −2 and rewrites the log; it does not count the quest and does not clear the quest name pref.
  - `receive_reward($q)` pays experience, gold, gems and quest points from the quest module's `reward_*` settings (experience and gold plus an extra amount per level), and then runs the quest's optional `reward_code` setting through `eval()`.
  - `requirements_met($q)` is 1 when the player's level, hero points (`gamescompleted` pref of `wayofthehero`) and dragon kills are inside the quest's `req_*` ranges, the quest named in `req_quest` is completed (station −1), and no other quest is in progress. A superuser passes the range checks when the quest's `req_superuser` is on, but not the "no other quest" check.
- **Language:** the three modules are in English, but the reward lines in `lib/quests.php` are in German ("Du erhältst ... Erfahrungspunkte / Goldstücke / Edelsteine / Questpunkte"). The pack's German folder has the very same `lib/quests.php`, so the English pack never got an English version of it. The file is saved as ISO-8859-1, not UTF-8.
- **Download and licence:** the module's own download field points to `beta.lotgd.de/downloads/questpack.zip`; this copy came from the Wayback Machine capture of the `www.lotgd.de` address. The pack's readme asks only two things: keep the copyright information intact, and email any new quest you write to the author. Only `quest_littlegirl.php` has a header ("Copyright 2004 by Christian Rutsch ... Developed und the CCL", as written there); no file states a licence.
- **In this repo:** besides the three English modules and `lib/quests.php`, `classic-lotgd/questbasics/README` is the pack's readme, and `classic-lotgd/questbasics/german/` holds the pack's German-language copies of the three modules (the German readme and `lib/quests.php` are identical to the English ones and are not repeated).

## Settings
None. (The quest modules have their own settings; see [quest_littlegirl](quest_littlegirl.md).)

## Player preferences
| Preference | Description | Default |
|---|---|---|
| questinprogress | Is the player currently engaged with a quest? | false |
| questinprogressname | The name of that quest (view only) | (empty) |
| questscompleted | How many quests completed | 0 |
| questpoint | Questpoints the player has received | 0 |
| questpointspent | Questpoints the player has spent | 0 |

## Hooks
- `village`: "Mysterious Hut" nav (all villages).
- `bioinfo`: shows the player's current quest.
- `biostat`: "Completed Quests" line.
- `dk-preserve`: registered, but there is no code for it.
- Raises the module hooks `questhut` and `questhutpointsdesc` for other modules.

## Database & files
- Creates the tables `quests` (`entryid`, `questname`, `queststation`, `questdescription`) and `questlog` (`logid`, `userid`, `queststation`, `questname`, `reachingdate`) on install if they do not exist. The names are not passed through the table prefix.
- **Uninstall drops both tables**, which wipes every quest's text and every player's quest log.
- `lib/quests.php` is a core-level `lib` file (the readme says to copy it to the game's `lib` folder). In this repo it is `classic-lotgd/lib/quests.php`.

## Notes
- **Security (`eval`):** `receive_reward()` in `lib/quests.php` runs the quest module's `reward_code` setting through `eval()` when a quest ends. None of the three modules in the pack declares that setting, so it only matters when another quest module adds it, but anyone who can change that module setting could then run PHP on the server. Players cannot; staff with access to module settings can.
- **Security (SQL):** the `bioinfo` hook pastes the stored quest name into `... WHERE questname = '<name>'` unescaped. The name is set by the quest modules' own code (`start_quest("quest_littlegirl")`), not by players, so it is not player-reachable as the pack is written; a quest module that took the name from user input would make it injectable. `lib/quests.php` builds its `questlog` queries the same way from `$q` and `acctid`.
- **Bug (wrong points figure):** the version history says 1.1 changed `questpoint` and `questpointspent` from `$session['user']` fields to prefs, but the file still says 1.0 and `questbasics_run()` shows `$session['user']['questpoint']` (an old, now missing field) in the hut greeting, so the "received" number is blank or 0. The "available" number next to it is right, because it is worked out from the prefs. On Resurrection the missing field is a notice, which stops the page.
- **Bug (entry check):** the hut checks `questpoint > 0` (points ever received), not the available points. A player who has spent every point can still enter.
- **Bug (hero points):** `requirements_met()` reads the `gamescompleted` pref from a module named `wayofthehero`, which is not in the pack or this repo. With that module missing the value is most likely empty, so an ordinary player cannot meet a quest's default minimum of 5 hero points; only superusers can, or the minimum has to be set to 0.
- **Bug (log message):** `receive_reward()` passes `$rewardquestpoints`, a variable that does not exist, to `debuglog()`, so the debug log never records the quest points.
- **Bug (failure):** `end_quest_failure()` clears the in-progress flag but leaves `questinprogressname` set (`end_quest()` clears both), and it does not add to `questscompleted`. The Questbook reads the name pref, so it still treats the failed quest as the current one. Nothing in the pack calls this function.
- **Unquoted array keys:** `$session[user][acctid]`, `$args[acctid]`, `$args[name]` and `$row[questdescription]` are written without quotes in all three modules and the lib file. Old PHP treated them as strings with a notice; PHP 8 stops with "Undefined constant".
- The modules `cityamwayr` and `hokagevillage` block `questbasics` inside their cities, which hides the Mysterious Hut there.
- The quests that need this module: `quest_littlegirl` and `questbook` (same pack), and from other authors `quest_beanquest`, `quest_gemtears`, `quest_lostson` and `qpconversion`.
