# Donation points for DKs

`classic-lotgd/dkdonationreward.php` · **Category:** Rewards · **Version:** 1.0 · **Author:** Qwyxzl
**Requires:** None
**Source:** dkdonationreward.zip from dragonprime-reborn.ca

## Summary
Gives players free donation points every N dragon kills, with an optional message on the dragon-kill screen.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving this dragon kill donation reward out.

## What it does
- When a player kills the dragon and their dragon-kill count is a multiple of `dks` (default every 10th kill), `numpoints` (default 100) is added to their total donation points.
- On the same kill, `message` is shown on the dragon-kill text page.

## Settings
| Setting | Description | Default |
|---|---|---|
| dks | Number of dragon kills between rewards (minimum 1) | 10 |
| numpoints | Number of donation points to give as a reward | 100 |
| message | Message to display when the reward is given | (empty) |

## Player preferences
None.

## Hooks
- `dragonkill` – adds the donation points.
- `dragonkilltext` – shows the message.

## Database & files
None.

## Notes
- The points are added to `donation` (lifetime total) rather than tracked separately, so they cannot be told apart from real donations.
- With an empty `message`, blank lines are still printed.
