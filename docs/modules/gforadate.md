# Gift for a Date

`classic-lotgd/gforadate.php` · **Category:** General · **Version:** 1.0 · **Author:** CortalUX
**Requires:** None
**Source:** gforadate.zip from dragonprime-reborn.ca

## Summary
Gives every player a gem gift at their first new day on an admin-chosen date, with an admin-written reason. It also hard-codes a gift every year on 10 May (the author's birthday).

## What it does
- At each player's new day, if the current time is within 24 hours after the `date` setting, the player gets `gems` gems (minimum 1) once, with the message "This is because... <reason>".
- `maxUser` can limit how many players get the gift (0 = unlimited); `count` tracks how many have.
- On 10 May every year every player also gets `gems` gems once, with the message "This is because it's CortalUX's birthday!!".
- On any other day the player's `reward` flag and the global `count` are reset.
- Readme: `modules/gforadate/readme.txt` (copy and activate only).

## Settings
| Setting | Description | Default |
|---|---|---|
| gems | Gems in the reward | 3 |
| maxUser | Maximum number of users to get the reward (0 = unlimited) | 0 |
| date | Day users get a reward (date picker, next 90 days) | today at install time |
| count | Users so far (view only) | 0 |
| reason | The reason for the reward | `@Because!! |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| reward | Got gem reward | No |

## Hooks
- `newday`: gives or resets the gift.

## Database & files
None.

## Notes
- The 10 May birthday gift cannot be switched off without editing the code.
- The `maxUser` check only works for 0 or 1. Any other value (e.g. 10) matches no branch on the gift day, so the code falls to the "reset" branch and nobody gets the gift.
- `count` is incremented even for players who already received the gift.
- Because every non-gift new day resets `count` globally, a player whose new day falls outside the window resets the counter for everyone.
