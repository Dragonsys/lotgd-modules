# Quiz Loader

`classic-lotgd/quizload.php` · **Category:** Village · **Version:** 3.01 · **Author:** DaveS
**Requires:** None
**Source:** quizload.zip from dragonprime-reborn.ca

## Summary
A village "Quiz HQ" where players answer up to 8 multiple-choice riddles, one attempt per day, and win gold, gems and an optional title when all are solved. It also acts as a hub for add-on quizzes (Quiz Game 1, Quiz Game 2). On PHP 8 its hook code crashes (see Notes).

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- "Quiz HQ" in the market nav of `quizloadloc` (hidden while `quizhold` is on). First visit shows an intro by two staff characters (`introperson1`, `introperson2`) and the rules.
- The main quiz is listed while the player has not solved it, the winner limit (`limitwin`) and day limit (`limitlong`) have not been reached, and `quizhold` is off. Other quiz modules add their own links through the `quiznav-quizload` hook.
- Each riddle shows up to 5 lines and 10 answers (the correct one plus 9 wrong ones) in one of three shuffled orders. One answer per day across the whole quiz, right or wrong; wrong answers just get a joke.
- After the last riddle: news line, optional title change to `titleto` (default "Mathemagician"), `goldaward` gold (250) and `gemaward` gems (1). The quiz name is added to the player's "Quiz Book" (last 20), which can be shown as a nav on their bio page (`quizbookbio`).
- `resetquiz`: at the next new game day all players' progress is cleared, the winner and day counters reset and `quizhold` turned off. Use it after loading new questions.
- The settings also hold a complete "Backup" quiz (settings ending in `a`/doubled letters, default "Creatures of the Kingdom"); the code never reads it. It is a store for the admin to copy into the main fields by hand.
- Default quiz: "Sequences & Series Quiz" (number/letter series).

## Settings
| Setting | Description | Default |
|---|---|---|
| quizloadloc | Where the Quiz HQ appears | server village name |
| introperson1 | Office person 1 | Phair |
| sexintro1 | Sex of person 1 (0 female, 1 male) | 1 |
| introperson2 | Office person 2 | Lan |
| quizbookbio | Show completed quizzes (Quiz Book) on bios | 1 |
| gemaward | Gems awarded | 1 |
| goldaward | Gold awarded | 250 |
| quizname | Quiz name | Sequences & Series Quiz |
| announce1–4 | Four description lines | (verse) |
| riddlenum | Number of riddles (1–8) | 8 |
| titleyes | Offer a title for completing | 1 |
| titleto | Title (no spaces) | Mathemagician |
| limitwin | Max winners (−1 = no limit) | −1 |
| currentwin | Winners so far | 0 |
| limitlong | Days until auto-close (−1 = never) | −1 |
| currentlong | Days open so far | 0 |
| quizhold | Close the quiz | 0 |
| resetquiz | Reload the quiz at next new day | 0 |
| riddleNa–e, answerN, wrongNa–i, reminderN, quizzerN, sexofqN | Per-riddle text, correct answer, 9 wrong answers, source note, asker (N = 1–8) | see source |
| quiznamea, announce1a–4a, riddlenuma, titleyesa, titletoa, and doubled-letter riddle fields | Backup quiz (not used by code) | Creatures of the Kingdom |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| mainintro | Heard the opening speech | 0 |
| current | Riddle currently being answered | 0 |
| solved1–8 | Solved riddle N | 0 |
| solvedquiz | Solved the whole quiz | 0 |
| triedtoday | Answered a riddle today | 0 |
| quiztotal | Number of quizzes solved | 0 |
| quizsolv1–20 | Names of solved quizzes | 0 |

## Hooks
- `village`: Quiz HQ nav.
- `newday`: clears `triedtoday`.
- `newday-runonce`: counts days open; performs `resetquiz`.
- `changesetting`: follows a renamed capital.
- `bioinfo`: "Quiz Book" link.
- `footer-prefs`: registered but not handled.

Provides hook `quiznav-quizload` for other quiz modules.

## Database & files
No tables. Page code in `modules/quizload/quizload.php`. Bulk-updates `module_userprefs` on reset.

## Notes
- **PHP 8:** `quizload_dohook()` reads `$session[user][acctid]` and `$args[acctid]` with bare-word keys; on PHP 8 these are undefined-constant errors, so every hooked page (village, newday, bio) fails. Quote the keys before using it on modern PHP.
- The correct answer always uses the same op (`op=99hkj4knvl46`) on every riddle, while each wrong answer has its own; a player who looks at link URLs can identify the right answer.
- The "yesterday" message uses a misspelled `$curretlong` and never shows.
- Completing a quiz with a title offer blocks the village link, but "Return to Quiz HQ" is only blocked on that page; leaving via other paths skips the reward.
