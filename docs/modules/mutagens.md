# Mutatious Blood Pathogens

`classic-lotgd/mutagens.php` · **Category:** Mutations · **Version:** 1.0 · **Author:** Eric Stevens & JT Traub
**Requires:** None
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
A hub for "blood pathogen" modules such as lycanthropy: it runs a forest event that infects the player with one of the pathogens active today. It does nothing on its own; pathogen modules (e.g. `lycanthropy`) supply the diseases and their effects.

## What it does
- **New day:** each player rolls to be immune for the day (`immune_chance`%, default 7).
- **Forest event:** only possible when the player is not immune and at least one pathogen module reports itself active today (`mutagens-pathogens` hook). One active pathogen is chosen at random, stored in the `pathogen` pref, and the `mutagens-infect` hook lets the pathogen module describe the infection. If none is active, a harmless "sudden noise" text is shown.
- Infection is permanent: nothing in this module clears `pathogen`, and a later infection replaces it.

## Settings
| Setting | Description | Default |
|---|---|---|
| infect_chance | Percent chance for infection event (0–10) | 3 |
| immune_chance | Percent chance the player is immune (0–25) | 7 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| pathogen | Name of the pathogen | None |
| immune | Player is immune today | 0 |
| infected | Player is infected | 0 |

## Hooks
- `newday` – daily immunity roll.
- `village` – registered, no handler (the code is commented out).
- Event hook `forest` – chance from `mutagens_chance()`, 0 if immune or no pathogen is active.

Provides the hooks `mutagens-pathogens` (pathogen modules add their name when active) and `mutagens-infect` (infection text/effects).

## Database & files
None.

## Notes
- **Bug:** the forest event chance uses `immune_chance` (7%) instead of `infect_chance`; `infect_chance` is never used.
- The `infected` pref is never set (and its definition `bool,0` is missing the `|`), so the "halve chance if infected" branch never applies.
- Large blocks of earlier design are commented out.
