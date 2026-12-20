# Sentry Duty

`classic-lotgd/sentryduty.php` · **Category:** Village Specials · **Version:** 1.4 · **Author:** Robert
**Requires:** None (uses alignment if active)
**Source:** sentryduty_v1xx0.zip from dragonprime-reborn.ca

## Summary
A village event where the Mayor drafts the player for guard duty once per dragon kill, costing a few forest turns. Pure flavour plus a turn cost; no reward.

## What it does
- Village event (chance 50). If the player has at least 3 turns and has not done duty since their last dragon kill, the Mayor sends them to the Guard Tower. The only nav offered is **Report for duty**, so the player cannot decline.
- Duty costs `turns` forest turns (default 2), adds a news line, and marks the player as having done duty. Flavour text on the way depends on alignment (good/evil thresholds from the alignment module) and names the `vnamef`/`vnamem` NPCs.
- Otherwise one of four flavour messages is shown and the player continues on.
- New day prints a reminder of whether duty has been done; a dragon kill clears it.

## Settings
| Setting | Description | Default |
|---|---|---|
| turns | Turns lost doing duty (2-10) | 2 |
| vnamef | Name of female the player waves to | Violet |
| vnamem | Name of male the player waves to | Seth |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| didduty | Did Sentry Duty this dragon kill | 0 |
| totalduty | Total times player did Sentry Duty | 0 |

## Hooks
- `newday`: prints a duty status message.
- `dragonkill`: resets `didduty`.
- Event hook `village` (chance 50).

## Database & files
None.

## Notes
- `$today` is never initialised, so `didduty` and `totalduty` are both always set to 1; `totalduty` never counts above 1.
- The player needs only 3 turns to be drafted, but `turns` can be set up to 10, so turns can go negative.
- The evil-alignment text for the female NPC is crude ("that bitch ... give her the finger").
