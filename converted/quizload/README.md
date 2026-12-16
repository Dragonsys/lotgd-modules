# Quiz Loader

`quizload.php` · **Category:** Village · **Version:** 4.0.1 · **Author:** DaveS

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
The Quiz HQ, a village office where staff load a quiz of up to eight riddles. Each player may answer one riddle a day,
choosing among the right answer and up to nine wrong ones. A player who answers every riddle right wins gold, gems and an
optional title, is entered in a personal "Quiz Book" shown on their biography, and the quiz can be limited by the number
of winners or the days it stays open. Other quiz modules (such as Quiz Game 1) list themselves in the HQ.

## Installing on Resurrection
1. Copy `quizload.php` into the game's `modules/` folder. (The original is `quizload.php` plus a support file
   `quizload/quizload.php`; they are merged into this one file, so there is no support folder.)
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `quizload` 4.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'quizload'` to `resurrection_bundled_modules()` and
   `'quizload' => '4.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
The settings page keeps the original's fields:

| Setting | Description | Type | Default |
|---|---|---|---|
| quizloadloc | Where the Quiz HQ is (village name) | string, 50 | the village's name |
| introperson1, sexintro1, introperson2 | The two people who run the office | text, enum, text | Phair, male, Lan |
| quizbookbio | Show the Quiz Book link on a player's biography | bool | 1 |
| quizname, gemaward, goldaward, riddlenum, titleyes, titleto | The quiz's name, rewards, number of riddles (1 to 8) and optional title | text, int, range, bool, text | Sequences & Series Quiz, 1, 250, 8, 1, Mathemagician |
| limitwin, currentwin, limitlong, currentlong | Limit of winners and of days the quiz stays open (-1 for no limit), and the running counts | int | -1, 0, -1, 0 |
| quizhold, resetquiz | Close the quiz; reload it (clear every player's progress) at the next daily maintenance | bool | 0, 0 |
| announce1 to 4 | The four announcement lines | text | (sample lines) |
| riddle1a to riddle8e, answerN, wrongNa to wrongNi, quizzerN, sexofqN | Each riddle's five text lines, right answer, up to nine wrong answers, speaker and the speaker's sex | text, enum | (eight sample riddles) |
| the settings ending in `a` (quiznamea, announceNa, ...) | A "backup quiz" kept for staff to copy from. The module never reads them, as in the original. | text | (sample) |

| Preference | Description | Type | Default |
|---|---|---|---|
| mainintro | Whether the player has heard the opening speech | bool | 0 |
| solved1 to solved8, solvedquiz | Riddles solved, and the whole quiz | bool | 0 |
| triedtoday | Whether the player has tried a riddle today | bool | 0 |
| titlepending | The player has won and not yet answered the title offer | bool | 0 |
| quiztotal, quizsolv1 to quizsolv20 | The Quiz Book: quizzes won, and the names of the first 20 | int, text | 0 |

One more setting, `secret`, is made at install and is not shown: the server's key for the order of the answers.

## Changes from the original
- Version raised from 3.01 to 4.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 4.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/quizload/quizload.zip>). Nothing else changed from the tested 4.0.
- Added the entry guard; dropped the closing `?>`. `quizloadloc` was a `location` setting, which Resurrection refuses; it
  is now a `string` of 50 characters with the same default and follows a renamed village. The module and its support
  file are merged. The riddle pages, the answers and the reset are written once and driven by the settings instead of
  being copied for each riddle (which hid several bugs: riddles 2 to 4 used `$numberpost` and `letter2` to `letter4`
  that were never defined, riddle 8 read speaker 7, and `$curretlong` was misspelled so the day line never showed).
- **Answering is a POST, and the right answer cannot be read from the page.** In the original every riddle's right answer
  went to the same address, so any player could see which button was right. Each riddle is now one form with the game's
  one-use action token (scope `quizload-answer`); its buttons are the answers, shuffled by a server-side key and a random
  number for each page view, so the order differs on every load and the right one is not marked in the page. The answer is
  checked on the server.
- **One try a day holds.** The player's try is checked in `resurrection_player_mutation()` with the module's preference
  rows locked: the quiz is open, the riddle is one of the quiz's riddles and not solved, and the player has not tried
  today. A form from before the new day, or from another riddle page, is refused.
- **The reward is paid once.** The reward, `solvedquiz` and the Quiz Book entry are set in the same step as the last right
  answer; nothing in the page can pay it again. A win is logged with `debuglog` and announced in the news.
- **The title offer is two buttons, and survives leaving the page.** In the original, leaving the page before choosing
  a title left the quiz stuck. The prize is now paid first; the title offer is stored (`titlepending`) and shown again at
  the Quiz HQ until answered. Each button is a POST with its own token; a title that does not fit beside the name is
  refused politely.
- `limitwin` and `limitlong` (and "Close the quiz") are applied: the original displayed them and never enforced them for
  the quiz page. The daily maintenance (`newday-runonce`) counts the days and, when asked, clears the players' quiz
  preferences with one bound statement (the Quiz Book totals are kept).
- The Quiz Book on the biography page read two bare words (`$session[user][acctid]` and `$args[acctid]`), which stops
  the game on PHP 8; it now reads the biography's account number and returns to that biography.
- Every `get_module_setting()`/`get_module_pref()`/`set_module_pref()` names the module.

## Limits on Resurrection
- The answers are shown as buttons in a random order, so a player cannot keep a list of positions; two riddle pages open at
  once in two tabs will not both work (the later page's form replaces the earlier one's).
- The Quiz HQ and its quiz pages are open to every player; only the village link is hidden when the quiz is closed.

## Original
The unconverted module and its documentation: [`modules/quizload.php`](../../modules/quizload.php),
[`modules/quizload/quizload.php`](../../modules/quizload/quizload.php), [`docs/modules/quizload.md`](../../docs/modules/quizload.md).
