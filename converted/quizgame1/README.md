# Quiz Game 1

`quizgame1.php` · **Category:** Village · **Version:** 4.0.1 · **Author:** DaveS

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
The "New Player Exam": a quiz for new players to find their way around the realm. Seven riddles, one a day, each answered
by choosing among ten answers; the player keeps one letter of each right answer, and the eighth riddle asks for the
anagram of those letters (the name "Durnick", the bounty man). Winning pays gold and gems and optionally a title. It lists
itself in the Quiz Loader's HQ when that module is active, and otherwise has its own link in the village.

## Installing on Resurrection
1. Copy `quizgame1.php` into the game's `modules/` folder. (The original is `quizgame1.php` plus a support file
   `quizgame1/quizgame1.php`; they are merged into this one file, so there is no support folder.)
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `quizgame1` 4.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'quizgame1'` to `resurrection_bundled_modules()` and
   `'quizgame1' => '4.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

The Quiz Loader (`quizload`) is optional. With it active the exam is listed in the Quiz HQ and a win is also entered in the
player's Quiz Book; without it the exam shows in the village (`quizgame1loc`) and keeps no book.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| quizgame1loc | Where the exam office is, when the Quiz Loader is not active (village name) | string, 50 | the village's name |
| gemaward, goldaward | The reward | int | 1, 100 |
| quizname, announce1 to 4 | The name and the four announcement lines | text | New Player Exam, (sample) |
| titleyes, titleto | Offer a title for winning, and which | bool, text | 0, LilSlayer |
| limitwin, currentwin, limitlong, currentlong | Limit of winners and of days the exam stays open (-1 for no limit), and the running counts | int | -1, 0, -1, 0 |
| quizhold, resetquiz | Close the exam; reload it (clear every player's progress) at the next daily maintenance | bool | 0, 0 |
| riddle1a to riddle7e, answerN, letterN, reminderN, wrongNa to wrongNi, quizzerN, sexofqN | Each riddle's text, right answer, which letter of the answer to keep, where the answer is found, wrong answers, speaker and sex | text, range, enum | (seven sample riddles) |

| Preference | Description | Type | Default |
|---|---|---|---|
| heardthis | Whether the player has heard the opening speech | bool | 0 |
| solved1 to solved8 | Riddles solved (8 is the final riddle, the exam) | bool | 0 |
| triedtoday | Whether the player has tried a riddle today | bool | 0 |
| titlepending | The player has won and not yet answered the title offer | bool | 0 |

One more setting, `secret`, is made at install and is not shown: the server's key for the order of the answers.

## Changes from the original
- Version raised from 3.03 to 4.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 4.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/quizgame1/quizgame1.zip>). Nothing else changed from the tested 4.0.
- Added the entry guard; dropped the closing `?>`. `quizgame1loc` was a `location` setting, which Resurrection refuses; it
  is now a `string` of 50 characters with the same default and follows a renamed village. The module and its support file
  are merged and the riddle pages are written once, driven by the settings.
- **The final answer could be taken again and again.** In the original the final-answer link (`op=FinalAnswer7`) paid the
  reward whenever it was opened, with none of the seven riddles solved, and could be opened repeatedly. The final riddle is
  now a form (scope `quizgame1-finalanswer`) shown only when all seven riddles are solved, and the server checks the seven
  solved, that the exam is not already won and that the player has not tried today before it pays. The reward and
  `solved8` are set in the same step, once. A direct address, a forged post, a form sent twice and a form from before
  another tab won the exam all pay nothing.
- **Answering is a POST with a one-use token, and the right answer cannot be read from the page.** Each riddle is one form
  with a token (scope `quizgame1-answer`) whose buttons are shuffled by a server-side key and a random number for each page
  view (the original tied each riddle's right answer to a fixed button). One try a day is enforced on the server.
- **Riddles 1 and 7 named places that do not exist in Resurrection** (Ella's dance studio, with a Piano, and Tynan's gym,
  with Adonis). Their default text and answers are changed to the Inn (its first letter, I) and the Bank (its third
  letter, N), so the seven kept letters are still I, U, D, K, R, C, N and the eighth riddle's answer is still Durnick. The
  other riddles (the Gypsy Hut, Crazy Audrey, the Darkhorse Tavern, the forest, the rock) already named things in
  Resurrection. Staff who changed the riddles keep their own text. The positions of the kept letters were checked against
  the answers.
- `limitwin`, `limitlong` and "Close the exam" are applied; the original displayed them and never enforced them. The daily
  maintenance counts the days and, when asked, clears the players' preferences with one bound statement.
- The title offer is two buttons (POST, own tokens), shown after the prize is paid and again at the Quiz HQ until answered;
  the original paid the prize only after the player chose.
- With the Quiz Loader active a win is added to the player's Quiz Book; the original wrote the loader's preferences
  whether or not the loader was active, which breaks on Resurrection when it is not.
- Every `get_module_setting()`/`get_module_pref()`/`set_module_pref()` names the module.

## Limits on Resurrection
- The final riddle's ten answers are fixed in the code (the right one is Durnick), as in the original.
- Two riddle pages open at once in two tabs will not both work (the later page's form replaces the earlier one's).
- The exam's pages are open to every player; only the links are hidden when the exam is closed or won.

## Original
The unconverted module and its documentation: [`modules/quizgame1.php`](../../modules/quizgame1.php),
[`modules/quizgame1/quizgame1.php`](../../modules/quizgame1/quizgame1.php), [`docs/modules/quizgame1.md`](../../docs/modules/quizgame1.md).
