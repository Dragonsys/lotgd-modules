# Offering Special

`classic-lotgd/offering.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None

## Summary
A village random event where a strange woman asks for a gold "offering" to the death overlord; paying it gives favor with the overlord.

## What it does
A village event (chance 10) that can appear up to 6 times per day. The woman asks for an amount that scales with the player:

`round(max(1, DK×10) × level × max(1, 5000 − maxHP) / 20000)` gold.

- **Give gold:** pay the amount and gain 15 favor (`deathpower`), or 10 if the player has more than 30 dragon kills.
- **Not enough gold:** she refuses and leaves.
- **Walk away:** nothing happens.

The seen count resets on new day.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seen | Times seen today (stored as a count despite the bool label) | 0 |

## Hooks
- `newday` — resets `seen`.
- Event hook `village` — chance 10 while `seen` is 5 or less, else 0.

## Database & files
None.

## Notes
- For low-DK, low-level players the formula rounds to 0 gold (e.g. 0 DK, level 1 gives 0.25 → 0), so the favor is free.
- The pref is declared `bool` but used as a counter.
