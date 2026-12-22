# Donation Day

`classic-lotgd/donationday.php` · **Category:** General · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** donationday.zip from dragonprime-reborn.ca

## Summary
Hands out free donation points: a few every new day and more for each dragon kill. Meant for servers that use donation points as an in-game currency without real donations.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the Donation Day handout.

## What it does
- Each new day the player gets `donationnewday` donation points (default 1).
- Each dragon kill gives `donationdk` donation points (default 20) with a message.

## Settings
| Setting | Description | Default |
|---|---|---|
| donationdk | Amount of donation points for a DK | 20 |
| donationnewday | Amount of donation points each new day | 1 |

## Player preferences
None.

## Hooks
- `newday` – adds the daily points.
- `dragonkill` – adds the DK points and shows a message.

## Database & files
- `modules/donationday/donationday.sql` – optional German translation of the DK message for the `translations` table (run manually).

## Notes
- Points are added to `donation` (lifetime total), so they mix with real donations.
