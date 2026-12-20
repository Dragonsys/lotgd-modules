# Cory's Caricatures

`classic-lotgd/caricature.php` · **Category:** Village · **Version:** 1.0 · **Author:** Chris Vorndran, Idea by cory
**Requires:** None
**Source:** caricature.zip from dragonprime-reborn.ca

## Summary
A village shop that paints a caricature for gold. Owning one gives a defence buff every new day until it "burns" after a set number of dragon kills. There is an optional Hall of Fame of the most expensive caricatures.

## What it does
- Market nav "Cory's Caricatures" in `caricatureloc`.
- Price: `gold` × (dragon kills ÷ `dks`) + charm. With defaults (20, 2) a 0-DK player pays only their charm value.
- Owning a caricature: each new day applies the "Caricature" buff, defence × `buff-strength` (default 1.3) for `buff-rounds` rounds (default 50).
- The caricature lasts `dks` dragon kills (default 2); on the next dragon kill after that it burns and can be bought again. Only one at a time.
- Hall of Fame: "Best Caricature" lists the top 10 prices paid (if `hof` is on).

## Settings
| Setting | Description | Default |
|---|---|---|
| buff-rounds | Rounds the buff lasts | 50 |
| buff-strength | Defence multiplier | 1.3 |
| dks | Dragon kills the caricature lasts | 2 |
| gold | Base cost (× DKs ÷ dks, + charm) | 20 |
| hof | Show a Hall of Fame page | 1 |
| caricatureloc | Village where the shop appears | default village |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| has | Owns a caricature | 0 |
| dks-since | Dragon kills since it was made | 0 |
| cost | Price paid | 0 |

## Hooks
- `village`: shop nav.
- `changesetting`: follows a village rename.
- `dragonkilltext`: counts dragon kills and burns the caricature.
- `footer-hof`: Hall of Fame link.
- `newday`: applies the buff.

## Database & files
None.

## Notes
- Setting `dks` to 0 causes a division by zero in the price calculation.
- The price can be fractional (not rounded).
