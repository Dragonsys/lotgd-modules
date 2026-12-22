# Subordinates by rank

`classic-lotgd/companions_rank_bleach.php` · **Category:** Companions · **Version:** 1.0 · **Author:** Oliver Brendel for legendofbleach.com / shinobilegends.com
**Requires:** None (core companions, `lib/playerfunctions.php`)
**Source:** companions_rank_bleach.zip from dragonprime-reborn.ca

## Summary
Written for a Bleach-themed server: at each new day, players are given free companion "subordinates" (fighters, healers and kidou/magic casters) according to their dragon-kill rank, up to a cap based on dragon kills.

## Resurrection compatibility
**Not planned for conversion.** It is Naruto or Bleach content for a system that is not converted or not planned.

## What it does
- On every new day, the player's command limit is min(8, dragon kills / 7). If they have fewer companions than that, new ones are added until the limit is reached:

| Dragon kills | Rank (flavour) | Companions offered (power) |
|---|---|---|
| 1–3 | senior student | 1 warrior (1) |
| 4–12 | shinigami | warrior (3), healer (5) |
| 13–24 | junior officer | warrior (3), magic (5) |
| 25–28 | senior officer | warrior (5), healer (7) |
| 29–36 | seated | warrior (6), magic (7) |
| 37–41 | fukutaicho | warrior (3), healer (5), magic (5) |
| 42–99 | taicho | 2 warriors, healer, magic (8) |
| 100+ | | 2 warriors, healer, magic (10) |

- Base stats: attack and defense = level + (DKs + bonus HP/5)/3, HP = level x 10 plus a random amount, plus power x 1–5 extra HP. Healers heal and magic users cast for "power". Names come from a fixed list (Shinosuke, Aiko, Hiro, ...) avoiding ones the player already has, then "Shinigami N".
- If the limit is already reached, each would-be assignment prints a "command limit" message.

## Settings
None.

## Player preferences
None.

## Hooks
- `newday`: assigns companions.

## Database & files
None. Companions are stored in the player's core companions data.

## Notes
- New companions are added every new day whenever the player is under the cap, so dead or dismissed subordinates are replaced for free daily.
- The limit is fractional (e.g. 6 DKs gives 0.86), so players with 1–6 DKs still get one companion.
- `companions_rank_bleach_display()` is dead code containing a Shinobi Legends welcome text; the flavour (shinigami, kidou, 4th division) is setting-specific.
