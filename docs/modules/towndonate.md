# Town Donation

`classic-lotgd/towndonate.php` · **Category:** General · **Version:** 3.0 · **Author:** DaveS
**Requires:** townfinance 2.0, taxation 1.0 (both by Sneakabout)
**Source:** towndonate.zip from dragonprime-reborn.ca

## Summary
Lets players donate spare gold to the town treasury from City Hall, with a Hall of Fame list of the most generous donors. Donations give no reward.

## What it does
- City Hall (`townfinance`) gets **Donate to the Kingdom**. The player types an amount; it is capped at the gold on hand (negative becomes 0), added to the player's total, the module's running total and the `townfinance` treasury (`totalcash`).
- If `usehof` is on, the Hall of Fame gets a **Philanthropists** page listing donors by total, `pp` per page (default 25).

## Settings
| Setting | Description | Default |
|---|---|---|
| totaldonated | Total donated so far | 0 |
| usehof | Use Hall of Fame | 1 |
| pp | Players per page in Hall of Fame | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| donated | How much the player has donated | 0 |

## Hooks
- `cityhall` – Donate link (hook provided by townfinance).
- `footer-hof` – Philanthropists link.
- `village` – registered but not handled.

## Database & files
No tables; the HoF reads `module_userprefs` joined to `accounts`. Writes the `townfinance` setting `totalcash`.

## Notes
- The POSTed amount is not cast to an integer: fractional amounts are accepted, and non-numeric input causes warnings (an error on PHP 8).
