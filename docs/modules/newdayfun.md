# NewDAY! Module

`modules/newdayfun.php` · **Category:** Administrative · **Version:** 1.1 · **Author:** Arune (Kevin Hatfield)
**Requires:** None
**Source:** newdayfun.zip from dragonprime-reborn.ca

## Summary
An admin switch that, when turned on, gives every non-staff player a "New Day" link in the village, Shades, graveyard and news, for events like "free new days" weekends.

## What it does
- While `newdaypriv` is on, players whose `superuser` value is 0 get a "New Day" nav linking straight to `newday.php` on the village, Shades, graveyard and news pages. Each click is a full new day; there is no limit.
- When the setting is off the module does nothing.

## Settings
| Setting | Description | Default |
|---|---|---|
| newdaypriv | Turn this module on? | 0 |

## Player preferences
None.

## Hooks
- `village`, `footer-shades`, `footer-graveyard`, `news-intercept`: add the link when enabled.

## Database & files
None.

## Notes
- Unlimited new days while enabled; remember to turn it off.
- Players with any superuser flag (including minor ones) do not get the link.
- Install prints a status message.
