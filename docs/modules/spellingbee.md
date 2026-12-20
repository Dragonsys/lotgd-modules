# Spelling Bee

`classic-lotgd/spellingbee.php` · **Category:** Forest Specials · **Version:** 3.12 · **Author:** DaveS
**Requires:** None
**Source:** spellingbee0.zip from dragonprime-reborn.ca

## Summary
A humorous forest event where the player stumbles onto a stage and must spell three words correctly to win a spelling bee hosted by a snobbish bee, or can attack the bee instead. Once per day.

## What it does
- Forest event with weight 100, unless the player has already met the bee today.
- After the intro the player can **compete**, **walk away** (no effect, just a closing joke), or **Smoosh the bee** (fight).
- **Competition:** three multiple-choice spelling questions, each picked at random from 4 words, each with 4 spellings. The bee can be attacked at any question.
  - Three right: gold = level x50 + 200, +2 forest turns, and a news line naming the winner as the Nth winner (counter `annualnumb`).
  - Any wrong answer: lose 1 forest turn, news "lost to a Chicken".
- **Fight:** the bee has player level-1, 1.2x the player's attack, 0.9x defence and HP equal to the player's max HP.
  - Win: experience = level x random(`expmin`..`expmax`) + DKs x4, +1 gold, -1 turn, and a 5-round "Speling Powre" buff (attack x1.04); news.
  - Lose: the player dies, loses 10% experience and all gold on hand; news.
- Every path ends with one of four animal jokes. The daily flag resets at new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| expmin | Experience for Bee: level x minimum | 25 |
| expmax | Experience for Bee: level x maximum | 50 |
| annualnumb | How many people have won the spelling bee | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| spellbee | Participated in the Spelling Bee this new day | 0 |

## Hooks
- Event hook `forest` – chance 100, 0 if already done today.
- `newday` – resets `spellbee`.

## Database & files
No tables. The pages after the intro live in `modules/spellingbee/spellingbee.php`, included from `spellingbee_run()`.

## Notes
- Answer ops are fixed codes (e.g. the correct answer to question 1 always uses `op=jj86bfea`), so a player who notices the link targets can always pick the right one.
- Turn losses are not floored, so forest turns can go to -1.
- The `annualnumb` ordinal suffix code is slightly off for some numbers (e.g. 111–113).
