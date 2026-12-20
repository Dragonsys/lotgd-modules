# Ambumule

`classic-lotgd/ambumule.php` · **Category:** Village Specials · **Version:** 1.3 · **Author:** Jake Taft (Zanzaras)
**Requires:** None
**Source:** Ambumule Module.zip from dragonprime-reborn.ca

## Summary
A small flavour event: the village "ambulance" (a mule cart) runs into the player. It can hurt or heal a little, or just be a joke.

## What it does
Village random event (chance `rawchance`, default 40). On the first sighting of the day one of three outcomes is picked at random (1 in 3 each):
- Run over: lose `damage` hitpoints (default 10, never below 1 HP) and a news line.
- Run over then patched up by a named medic: heal `heal` hitpoints (default 10, capped at max). If the player is then at full health they also gain 1 forest turn. News line.
- The crew checks the player, finds them alive and drives off. No effect.

Later sightings that day only show the cart parked outside the inn. The medic's name is picked from a hard-coded list (Ugarit, DeathScream, Goat, Wolff), which were players on the author's server; edit the `$RPS` array to change them.

## Settings
| Setting | Description | Default |
|---|---|---|
| damage | Damage taken when the AmbuMule runs over a player | 10 |
| heal | Hitpoints healed by the AmbuMule | 10 |
| rawchance | Raw chance of seeing the AmbuMule (10–90) | 40 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| sighted | Has the player encountered the AmbuMule today | 0 |

## Hooks
- `newday`: resets `sighted`.
- Event hook `village`: the encounter, chance `rawchance`.

## Database & files
None.

## Notes
- The event sets `specialinc` but never clears it and offers no navs; core clears it for single-page village events, so this works in practice.
- Outcome 3 mentions the "`<RPS>` clan" literally, a server-specific in-joke.
- The heal outcome also grants a turn to anyone already at full health.
