# Pinata

`classic-lotgd/pinata.php` · **Category:** Forest Specials · **Version:** 2.2 · **Author:** Elessa and Talisman
**Requires:** None (optional `gardenparty`, `cities`)

## Summary
A green-dragon pinata the player can swat for a random reward or mishap. Appears as a forest event and, optionally, in the Gardens during garden parties or all the time.

## What it does
- **Forest event** (chance 100): swing or walk away.
- **Gardens:** shown when `active` is on, or when `party` is on, `gardenparty` is active and a party is running. Each player can swat it `maxhit` times per day (default 1); after that the broken pinata is described.

Each swing rolls 1–9:

| Roll | Result |
|---|---|
| 1 | Twisted ankle: lose 1 forest turn (if any) and HP drops to 10% |
| 2–3 | Full heal (if below max) and +1 forest turn |
| 4 | +1 gem |
| 5 | Lose 1 gem (if any) |
| 6 | Lose 10% of gold on hand |
| 7 | +1 travel today (reduces `cities` `traveltoday`); without `cities`, same as 8–9 |
| 8–9 | +1 forest turn |

`hittoday` resets on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| active | Always active in the Gardens | 0 |
| maxhit | Times a player can hit the pinata in the Gardens each day | 1 |
| party | Active in Gardens during Garden Parties (ignored if `gardenparty` is inactive) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hittoday | Times the player has hit the pinata today (Gardens only) | 0 |

## Hooks
- `newday` — resets `hittoday`.
- `gardens` — shows the pinata and nav.
- Event hook `forest` — chance 100.

## Database & files
None.

## Notes
- The forest event has no daily limit; `maxhit` only applies to the Gardens.
- Gems and gold losses are logged with `debuglog`.
