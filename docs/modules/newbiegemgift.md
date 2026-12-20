# Newbie gem gift

`classic-lotgd/newbiegemgift.php` · **Category:** Rewards · **Version:** 1.0 · **Author:** Qwyxzl
**Requires:** None
**Source:** newbiegemgift.zip from dragonprime-reborn.ca

## Summary
Gives each new player a one-time gift of gems, with a thank-you message, after a set number of new days.

## What it does
- On each new day the player's day counter goes up until it reaches `target`; on the next new day they receive `numgems` gems and the `message` is shown in a starred box. It happens once per account.
- By default only players with 0 dragon kills qualify (`givetodked` changes that).
- `givetoold` is meant to exclude players who existed when the module was installed.

## Settings
| Setting | Description | Default |
|---|---|---|
| givetoold | Give to the players already on the server? | 1 |
| givetodked | Give the gift to players who have killed the dragon? | 0 |
| message | Message to display when giving out the gems | thank-you text, "two gems" |
| target | Number of days to wait before giving out the gems | 5 |
| numgems | Number of gems to give | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| isold | Was the player already created when this was installed | 0 |
| gotgems | Has the player received their gems yet? | 0 |
| numdays | Number of days that have passed | 0 |

## Hooks
- `newday`: counts days and hands out the gift.

## Database & files
None.

## Notes
- Install only sets `isold` for the admin doing the install, not for all existing players, so `givetoold = 0` does not actually exclude existing players.
- The default message says "two gems" regardless of `numgems`.
