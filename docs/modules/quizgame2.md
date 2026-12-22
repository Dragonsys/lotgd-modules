# Quiz Game 2: Gods and Goddesses

`classic-lotgd/quizgame2.php` · **Category:** Village · **Version:** 3.0 · **Author:** DaveS
**Requires:** None (optionally hooks into quizload)
**Source:** quizgame2.zip from dragonprime-reborn.ca

## Summary
A mythology quiz of up to 8 riddles about gods from different pantheons, for players with at least 10 dragon kills. Rewards gold, gems and the title "TheDivine". Works alone or as an extra quiz inside Quiz Loader.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert the mythology quiz.

## What it does
- **Access**: players with at least `dkmin` dragon kills (default 10). Without quizload, "<quizname> Quiz" in the market nav of `quizgame2loc`; with quizload, a link on the Quiz HQ page. Hidden once riddle 8 is solved (see Notes).
- One riddle attempt per day; `riddlenum` riddles (default 8), each with 10 answers in one of three shuffled orders.
- Winning: news line, optional title (`titleyes` on, `titleto` "TheDivine"), `goldaward` gold and `gemaward` gems.
- `resetquiz` clears all players' progress at the next new game day.
- The readme (`modules/quizgame2/readme.txt`) describes two alternative uses of differently packaged versions (overwriting Quiz Loader's main or backup quiz); only the standalone module is in this repo.

## Settings
| Setting | Description | Default |
|---|---|---|
| goldaward | Gold awarded | 100 |
| gemaward | Gems awarded | 1 |
| dkmin | Minimum dragon kills | 10 |
| quizname | Quiz name | Gods and Goddesses |
| announce1–4 | Description lines | (verse) |
| riddlenum | Number of riddles (1–8) | 8 |
| quizgame2loc | Where the quiz office appears (without quizload) | server village name |
| titleyes | Offer a title | 1 |
| titleto | Title (no spaces) | TheDivine |
| limitwin / currentwin | Max winners (−1 none) / winners so far | −1 / 0 |
| limitlong / currentlong | Days until auto-close (−1 never) / days open | −1 / 0 |
| quizhold | Close the quiz | 0 |
| resetquiz | Reload at next new day | 0 |
| riddleNa–e, answerN, reminderN, wrongNa–i, quizzerN, sexofqN | Riddle text, correct answer, source, 9 wrong answers, asker (N = 1–8) | see source |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| heardthis | Heard the opening speech | 0 |
| current | Riddle currently being answered | 0 |
| solved1–8 | Solved riddle N (solved8 also marks the quiz as won) | 0 |
| triedtoday | Answered today | 0 |

## Hooks
- `village`: quiz nav (only without quizload).
- `quiznav-quizload`: link on the Quiz HQ page.
- `newday`: clears `triedtoday`.
- `newday-runonce`: counts days; performs `resetquiz`.
- `changesetting`: follows a renamed capital.
- `bioinfo`, `footer-prefs`, `quizload`: registered but not handled.

## Database & files
No tables. Page code in `modules/quizgame2/quizgame2.php`.

## Notes
- `solved8` is used both for "riddle 8 solved" and "quiz won". With 8 riddles, a player who solves riddle 8 before the others loses the quiz link and cannot finish.
- The correct answer always uses `op=99hkj4knvl46`, so it can be spotted from the link URL.
- After winning, the Quiz Book entry is written to `quizgame2`'s own prefs instead of `quizload`'s (search-and-replace error), so it never appears in the Quiz Book.
- `limitwin`, `limitlong` and `quizhold` are displayed but not enforced.
