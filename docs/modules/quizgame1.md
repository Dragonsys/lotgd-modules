# Quiz Game 1

`classic-lotgd/quizgame1.php` · **Category:** Village · **Version:** 3.03 · **Author:** DaveS (from an original by DaveS and Kestrel Sky)
**Requires:** None (optionally hooks into quizload)
**Source:** quizgame1.zip from dragonprime-reborn.ca

## Summary
A "New Player Exam": seven riddles about core game locations, plus a final anagram riddle built from one letter of each answer. Rewards gold, gems and optionally a title. Works alone or as an extra quiz inside Quiz Loader's Quiz HQ.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- **Access**: without quizload, a nav in the market section of `quizgame1loc`; with quizload, a link on the Quiz HQ page. Hidden once the player has won.
- One riddle attempt per day. Riddles 1–7 each have 10 answers; the correct answer gives a letter position (`letterN`) to remember. When all seven are solved, riddle 8 lists the seven answers and letters and asks for the anagram (hard-coded answer "Durnick").
- Winning: news line, optional title (`titleyes`, `titleto` "LilSlayer"), `goldaward` gold (100) and `gemaward` gems (1). With quizload active the quiz name is added to the player's Quiz Book.
- `resetquiz` clears all players' progress at the next new game day.
- Default questions refer to core places: Ella's dance studio, the Gypsy hut, Crazy Audrey, Darkhorse Tavern, the forest, the rock-paper-scissors gnome, and Tynan's gym.

## Settings
| Setting | Description | Default |
|---|---|---|
| goldaward | Gold awarded | 100 |
| gemaward | Gems awarded | 1 |
| quizname | Quiz name | New Player Exam |
| announce1–4 | Description lines | (verse) |
| quizgame1loc | Where the quiz office appears (without quizload) | server village name |
| titleyes | Offer a title | 0 |
| titleto | Title (no spaces) | LilSlayer |
| limitwin | Max winners (−1 = no limit) | −1 |
| currentwin | Winners so far | 0 |
| limitlong | Days until auto-close (−1 = never) | −1 |
| currentlong | Days open so far | 0 |
| quizhold | Close the quiz | 0 |
| resetquiz | Reload at next new day | 0 |
| riddleNa–e, answerN, letterN, reminderN, wrongNa–i, quizzerN, sexofqN | Riddle text, correct answer, letter position, source, 9 wrong answers, asker (N = 1–7) | see source |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| heardthis | Heard the opening speech | 0 |
| current | Riddle currently being answered | 0 |
| solved1–7 | Solved riddle N | 0 |
| solved8 | Solved the final riddle (quiz won) | 0 |
| triedtoday | Answered today | 0 |

## Hooks
- `village`: quiz nav (only when quizload is not active).
- `quiznav-quizload`: quiz link on the Quiz HQ page.
- `newday`: clears `triedtoday`.
- `newday-runonce`: counts days; performs `resetquiz`.
- `changesetting`: follows a renamed capital.
- `bioinfo`, `footer-prefs`, `quizload`: registered but not handled.

## Database & files
No tables. Page code in `modules/quizgame1/quizgame1.php`. Writes quizload prefs `quiztotal`/`quizsolvN` when that module is active.

## Notes
- `limitwin`, `limitlong` and `quizhold` are only displayed, never enforced.
- Which answer is correct is hard-wired to a fixed nav position per riddle, and the riddle 8 answer and options are hard-coded; changing the question settings without editing the code breaks the quiz.
