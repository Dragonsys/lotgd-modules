# Hitchhiking Module

`classic-lotgd/hitch.php` · **Category:** Travel · **Version:** 1.1 · **Author:** Shannon Brown
**Requires:** None declared; built around the `cities` travel system.

## Summary
Lets a player who is stuck in an outlying village (no free travels and no forest fights left) hitch a wagon ride to the capital, in exchange for doing errands at the next new day. Skipping the errands damages their reputation.

## What it does
- **When offered:** on the travel page in any village except the capital, if the player has no free travels left (`count-travels` hook), no forest fights, and hasn't tried hitching today. Players with a history of ditched errands may be refused (bell-curve roll 0–5 compared with the `ditched` count).
- **Ride:** roll 1–100 against `danger` (default 10):
  - ≤ danger/3 (about 3%): robbed and killed, lose 5% experience, news item.
  - ≤ danger (about 7% more): badly hurt, HP to 10% (min 1), stay in the current village.
  - Otherwise: moved to the capital and owe errands.
- **Next new day:**
  - In the capital with errands owed: lose 1 forest fight and 20% of current HP; 70% chance to reduce `ditched` by 1.
  - Not in the capital with errands owed: `ditched` +1, and −1 astuteness in `matthias` if active.
  - No errands: 30% chance to reduce `ditched` by 1.
- **Inn:** while errands are owed, the inn room nav and `inncoupons` are blocked (you promised to sleep in the fields).
- All prefs reset on dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| danger | Chance (%) of being hurt or killed | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| ridetoday | Has player hitchhiked today | No |
| oweerrands | Does player owe errands after new day | No |
| ditched | Number of ditched errand attempts | 0 |

## Hooks
- `pre-travel` — offers the hitchhike link or explains why not.
- `newday` — errands penalty or reputation change.
- `inn` — blocks rooms and inn coupons while errands are owed.
- `dragonkill` — clears prefs.
- Calls `modulehook("count-travels")`.

## Database & files
None.

## Notes
- Hardening: `hitch_run` doesn't re-check eligibility (any `op` other than empty or `leave` performs the ride); it relies on the Hitchhike link only being offered to eligible players.
- Leftover `debug()` calls print Canhitch/Ditch values on the travel page (visible to users who see debug output).
