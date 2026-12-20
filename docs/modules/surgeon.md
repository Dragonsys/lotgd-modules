# Plastic surgeon

`classic-lotgd/surgeon.php` · **Category:** Village · **Version:** 1.0 · **Author:** Moi
**Requires:** None
**Source:** surgeon.zip from dragonprime-reborn.ca

## Summary
A village clinic ("Black Jack's Clinic") where players pay gems for an operation that raises or lowers charm, followed by a multi-day healing period with hitpoint loss.

## What it does
- Nav in the market section of the village set in `psloc`. Only available when not still healing from a previous operation.
- An operation costs `cost` gems (10). Roll 1–100:
  - up to `chance` (60): success, +`gain` charm (5);
  - next `chancefail` (10): failure, -`gain` charm;
  - otherwise the surgeon vanishes; no charge.
- After success or failure, hitpoints drop to 20% (min 1) and the player heals for `heal` (or `healfail`) ±3 days. During the first third of that period each new day costs 5–30% of current hitpoints.
- Superusers with `SU_DEVELOPER` get an "InstaHeal" nav that ends the healing period.

## Settings
| Setting | Description | Default |
|---|---|---|
| gain | Charm gained or lost | 5 |
| heal | Days to heal a successful operation | 20 |
| healfail | Days to heal a failed operation | 30 |
| cost | Cost in gems per operation | 10 |
| psloc | Where the surgeon appears | game's village name |
| chance | Chance for operation to succeed | 60 |
| chancefail | Chance for operation to fail | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| lastop | Days remaining to heal | 0 |
| res | Did the last operation succeed | 0 |

## Hooks
- `village` – clinic nav.
- `newday` – healing countdown and HP loss.
- `changesetting` – follows a village rename.
- `validatesettings` – rejects `chance + chancefail > 100`.

## Database & files
None.

## Notes
- Charm can go below 0 on failure.
- The operation runs on any op other than the listed ones; it relies on the nav flow (the "Pay" link is only shown when the player has enough gems).
