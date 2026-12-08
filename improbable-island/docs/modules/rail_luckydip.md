# Improbable Railway - Lucky Dip

`improbable-island/modules/rail_luckydip.php` · **Category:** Improbable Rail · **Version:** 2010-06-16 · **Author:** Shannon Brown, adapted by Sylvia Li for Improbable Rail
**Requires:** None declared; needs rail_ironhorse and the `rail/` helper folder
**Source:** lotgd-archivist/Improbable-Island

## Summary
A version of the classic Lucky Dip stall that sometimes rides the Improbable Island train. Players pay a little Requisition for a random small prize, including a rare chance at a rail playing card.

## What it does
- When a player boards the train, Elias is aboard with chance 1 in `ridechance` (default 10) and offers "Play Lucky Dip".
- Up to `tryallowed` (default 3) dips per day. Small dip costs `cost` (2 gold), large costs `lcost` (5 gold).
- Prize roll: a 1 in 25 (small) or 1 in 50 (large) chance of a "treasure" – a rail playing card if the player can receive one today (see `rail_collector`), otherwise a calle shell (+1 to `calletrader`'s `callecount` pref). Otherwise, equal chances of:
  - a cigarette (+1 gem),
  - 10 gold,
  - a cheap toy (nothing),
  - an iced cookie: HP ×1.05 if not above 110% of max, and a 1 in 4 chance of +25,000 stamina.
- "Leave" returns to the train.

## Settings
| Setting | Description | Default |
|---|---|---|
| tryallowed | How many tries per day | 3 |
| cost | Price to play small | 2 |
| lcost | Price to play large | 5 |
| ridechance | Elias is on the train one time out of how many | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| trytoday | Tries used today | 0 |

## Hooks
- `newday` – resets `trytoday`.
- `ironhorse-onboard` – Elias may appear on the train.

## Database & files
Uses `modules/rail/lib.php` (card finding) and `modules/staminasystem/lib/lib.php` for the stamina bonus.

## Notes
- Only reachable from `rail_ironhorse`, so it needs the whole Improbable Rail set (improbablehousing, iitems, staminasystem). Uses `calletrader`'s pref if that module exists.
- The large dip checks the small `cost` against the player's gold instead of `lcost`; the large link itself is only offered when the player can afford it, so this only matters if settings are changed.
- The large box has worse odds for the treasure (1 in 50) than the small one, deliberately ("Elias has a warped sense of humour").
- The cookie can lift hitpoints above maximum (up to about 115%).
