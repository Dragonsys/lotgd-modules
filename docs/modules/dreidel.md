# Dreidel

`classic-lotgd/dreidel.php` · **Category:** Village · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None

## Summary
A seasonal (Hanukkah) village stall where players buy sugared peanuts and play dreidel against three NPC children for small attack buffs. Peanuts have no value outside the stall and are thrown away each day.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- **Where:** "Peanut Stall" in the tavern nav section of the village set by `dreidelloc` (follows renames of the capital).
- **Buy Peanuts:** `cost` gold for a bag of 10 peanuts.
- **Eat Bag of Peanuts:** with 10+ peanuts, eat 10 for a "Sugar Rush!" buff (+2% attack, 10 rounds), up to 3 times per day. With fewer than 10 you just eat the rest with no buff.
- **How to Play:** explains the dreidel rules.
- **Play Dreidel** (needs 10+ peanuts): each of 4 players puts 1 peanut in the pot (pot starts at 4; only your peanut is real). The three NPCs spin first, then you, one round per "Continue". Each spin is equally likely:
  - Nun: nothing.
  - Gimmel: take the whole pot; game ends. If you win it you get a "Peanut Power!" buff (+5% attack, 20 rounds) and the peanuts.
  - Hey: take half the pot (rounded up).
  - Shin: add a peanut to the pot.
  - If the pot drops to 1, everyone adds one.
- **New day:** peanuts are discarded (with a message), eat counter and game state reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Price to buy peanuts (per bag of 10) | 5 |
| dreidelloc | Where does the stand appear | capital village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| peanuts | How many sugared peanuts does the player have? | 0 |
| eattoday | Bags eaten today (declared as bool, used as a count up to 3) | 0 |

Undeclared prefs used for game state: `pot`, `yourturn`, `canplay`, `turn`, `gamereset`, `gender` (read, never used).

## Hooks
- `changesetting` — moves the stall when the capital is renamed.
- `newday` — discards peanuts and resets state.
- `village` — adds the "Peanut Stall" nav.

## Database & files
None.

## Notes
- The player's own spin runs while `peanuts >= 0`, so a Shin with 0 peanuts takes the player to -1.
- Win text says "the other three groan" though there are only two other players besides the spinner.
- The game logic is spread over several undeclared prefs and is hard to follow; there is no real stake beyond the small buffs.
