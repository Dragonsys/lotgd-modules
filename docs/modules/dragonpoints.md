# Dragon points reset

`classic-lotgd/dragonpoints.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** ShadowRaven
**Requires:** None
**Source:** dragonpoints.zip from dragonprime-reborn.ca

## Summary
A Hunter's Lodge purchase that clears a player's spent dragon points so they can redistribute them, for donation points.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the dragon points reset.

## What it does
- In the Lodge, players with at least `cost` (1000) available donation points see "Reset Dragon points". The Lodge points list describes it (marked "Limited time only" if `limited` is on; the setting does nothing else).
- The reset is only allowed at level 15. It empties the player's dragon-point list, charges `cost`, counts the reset in `times`, and sets the last-hit time to zero so the next page is a new day where the points are spent again.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Donation points needed to reset dragon points | 1000 |
| limited | Show as "limited time only" | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| times | How many times this user has reset points | 0 |

## Hooks
- `lodge` – reset nav.
- `pointsdesc` – Lodge points description.

## Database & files
Updates `accounts.dragonpoints` directly.

## Notes
- The reset only clears the list; attack, defence and max HP already gained from the old points are not removed, so after respending the player has those bonuses twice until their next dragon kill recalculates them.
- Resetting `lasthit` also gives the player an extra new day (fresh turns, etc.).
- `dragonpoints` is set to an empty string rather than a serialized empty array.
- The reset page does not check the player's points again; it trusts that the Lodge nav is only offered when they can pay.
