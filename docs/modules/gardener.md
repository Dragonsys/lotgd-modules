# Gardener

`classic-lotgd/gardener.php` · **Category:** Gardens · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None

## Summary
A once-per-day quiz that teaches the rules of the Gardens chat area: a gardener asks a true/false question about Gardens etiquette and rewards correct answers with gold or a gem.

## What it does
- **Where:** a "Gazebo" nav either in the Gardens (if `gardens` is on) or in the market nav of the village set by `gardenerloc`. The optional `customtext` is printed there too.
- **Once per day:** "Try for a Reward" asks one of 20 fixed true/false statements (14 false, such as adult content or hitting players; 6 true, such as hugging, roleplay and reporting cruelty).
- **Correct answer:** 1 in 7 chance of a gem; otherwise gold = 0-20 + round(max(10, 200 - DKs) x 0.1) x level (about 20 x level at 0 DKs, falling to 1 x level at 190+ DKs).
- **Wrong answer:** no reward. Either way the player can't try again until the next new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| customtext | Custom message for server (textarea) | (empty) |
| gardens | Does the gazebo appear in the gardens? (yes overrides the city selector) | No |
| gardenerloc | In which city does the gazebo appear | capital village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seentoday | Has the player visited today? | No |

An undeclared pref `expectanswer` stores the right answer to the current question.

## Hooks
- `gardens` — adds the Gazebo nav in the Gardens (if `gardens` is on).
- `village` — adds the Gazebo nav in `gardenerloc` (if `gardens` is off).
- `changesetting` — follows renames of the capital.
- `newday` — resets `seentoday`.
- `footer-runmodule` — registered but does nothing.

## Database & files
None.

## Notes
- Uses `split()`, which was removed in PHP 7, so asking a question is a fatal error on PHP 7 or newer.
- The questions and answers are hard-coded in English in the source.
