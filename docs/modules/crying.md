# Crying Lady

`classic-lotgd/crying.php` · **Category:** Inn Specials · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None declared (needs `breakin` to ever trigger; optional `matthias`)

## Summary
An inn event that pays off the diamond ring found by breaking into the inn (`breakin` module). Returning the ring to its owner earns a tiger tooth bracelet, which other modules (`calleman`, High City) look for.

## Resurrection compatibility
**Not planned for conversion.** It does nothing without the unconverted `breakin` ring and its event chain.

## What it does
- The event can only happen in the capital's inn, for players who hold the ring from `breakin`, have not got the bracelet, and have not seen her today. Its chance is `rawchance` (default 25); otherwise 0.
- A woman is crying over a lost ring. The player chooses:
  - **Return the Ring** – the ring is removed and the player gets the tiger tooth bracelet. If `matthias` is active, +2 astuteness (once only). Then a roll of 1–5: 40% the partner approves (+1 charm), 20% the partner is jealous (-1 charm), 40% buff "Feelgood Vibes" (attack x1.05 for 15 rounds).
  - **Ignore the Lady** – nothing happens; she can appear again on a later day.

## Settings
| Setting | Description | Default |
|---|---|---|
| rawchance | Chance of seeing the lady when eligible (5–50) | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seentoday | Has seen the lady today | 0 |
| hasbracelet | Has the tiger tooth bracelet | 0 |
| upmatt | Matthias astuteness already awarded | 0 |

## Hooks
- `newday` – resets `seentoday`.
- Event hook `inn` – chance from `crying_seentest()` (see above).

## Database & files
None.

## Notes
- Reads/writes `breakin`'s `ring` pref and `matthias`'s `astuteness` pref; the bracelet pref is read by `calleman`.
- The partner reaction text assumes a partner of the opposite sex.
- The settings header is written `, title` with a leading space; empty `crying_run()` is dead code.
