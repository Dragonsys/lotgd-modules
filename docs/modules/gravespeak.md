# Grave Speak

`classic-lotgd/gravespeak.php` · **Category:** Graveyard · **Version:** 0.9 · **Author:** Chris Vorndran
**Requires:** None
**Source:** gravespeak.zip from dragonprime-reborn.ca

## Summary
Lets dead players buy, for favor, the ability to read and post in a living village's chat from the Shades ("speaks from beyond").

## What it does
- **Ramius's favors menu**: "Access Mortal Realm (N Favor)" appears when the player has at least `cost` favor (default 30). Buying it takes the favor and sets `access`. Buying again while access is active only gets a reminder.
- **Shades**: with access, "Speak to the Living" appears under Places.
  - With the `cities` module active the player chooses a village (from `validlocation`) and views/posts in that village's commentary.
  - Without `cities` the main village's commentary is shown.
  - Posts use the verb "speaks from beyond" and 25 lines are shown.
- If `take` is on, access is removed as soon as the commentary page is opened (the player can still post from that page).
- Access is cleared at the next new day either way.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Favor cost to speak to the living | 30 |
| take | Remove access after one visit to the commentary | No |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| access | Has access to talk to the living | No |

## Hooks
- `ramiusfavors`: purchase link.
- `footer-shades`: "Speak to the Living" link.
- `newday`: clears access.

## Database & files
Uses the core commentary table (village sections).

## Notes
- The purchase and speak pages don't check favor or `access` again and trust the links that lead to them.
- With `cities` active and `take` on, access is only removed after choosing a city (op `speak`), not on the city list.
