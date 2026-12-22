# Asgard, Valhalla City of Heroes

`classic-lotgd/hc.php` · **Category:** Valhalla · **Version:** 1.01 · **Author:** Chris Vorndran (Dead City), Valhalla Modification by Kalisiin
**Requires:** drinks (core); valhalla (not declared; uses its `ancienthall` hook and return link)
**Source:** ValhallaTenPack.zip from dragonprime-reborn.ca

## Summary
A city reached from the Valhalla Ancient Hall for players with enough dragon kills. Hiring a Valkyrie guide for favor unlocks a well with a random daily boon or penalty, a chat area and a free tavern. Adapted from the "Dead City" module.

## Resurrection compatibility
**Not planned for conversion.** I'm not planning to convert this city.

## What it does
- **Ancient Hall**: "Journey to Asgard" (name from `cname`) for players with at least `dk` dragon kills (default 5).
- **Hire a Valkyrie** for `vcost` favor (default 5). Without one only the hire link is shown. The Valkyrie leaves at every new day.
- With a Valkyrie the city shows:
  - **Well of Wisdom** (once per day): Mimir does one of four things at random:
    - takes 1 graveyard fight (or 1–10 favor if the player has none);
    - gives +1 graveyard fight;
    - sets soulpoints to 1;
    - makes the Valkyrie vanish.
  - **Folkvang**: commentary area `hc-folkvang` ("Ask advice of the fallen warriors"), with a link to the tavern.
  - **Tavern** (`pname`, default Thor's Hammer): Honey Mead, Fire Whiskey or Thor's Hammer, all free. Each adds 20–66 drunkenness and 1 hard drink to the drinks module prefs. Players over `dval` (60) are refused.
- "Return to Valhalla" goes to `runmodule.php?module=valhalla&location=valhalla`.

## Settings
| Setting | Description | Default |
|---|---|---|
| dk | Dragon kills needed for the city | 5 |
| vcost | Cost of a Valkyrie (favor) | 5 |
| cname | City name | Asgard |
| pname | Tavern name | Thor's Hammer |
| dval | Drunkenness above which the tavern refuses service | 60 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| Valkyrie | Has hired a Valkyrie | No |
| valkyrie-color | Colour code of the Valkyrie's text | `Q |
| booned | Visited Mimir today | No |

## Hooks
- `ancienthall`: city link.
- `newday`: removes the Valkyrie, resets `booned`.
- `moderate`: adds the `hc-folkvang` section to comment moderation.
- Provides hooks `hc-hero`, `hc-monument`, `hc-heroes` for other modules to add city links.

## Database & files
Commentary section `hc-folkvang` (deleted on uninstall). Uses drinks module prefs `drunkeness` and `harddrinks`.

## Notes
- The pref is declared as `Valkyrie` but the code reads and writes `valkyrie`; the declared default and the admin pref editor do not match the stored value.
- The random Valkyrie colour is saved to an undeclared pref `v-color` that is never read; the text always uses `valkyrie-color`.
- The newday check removes the Valkyrie every day (alive or not), so the favor cost buys one day.
- Drinks cost nothing, unlike the core inn.
- The well page calls `page_header()` a second time.
