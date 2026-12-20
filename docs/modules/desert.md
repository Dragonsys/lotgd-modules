# The Desert

`classic-lotgd/desert.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Christian Rutsch
**Requires:** None (description says it needs game version 1.1.1 and the translation engine enabled; uses `oasis` for the default location if active)
**Source:** desert0.zip from dragonprime-reborn.ca

## Summary
Turns the forest of one chosen city into a desert: new description, desert-only creatures, an experience bonus and no forest special events there.

## What it does
- In the configured city the village gets a "The Desert" nav (to `forest.php?location=wueste`) under the gate section.
- When a player in that city is in the forest:
  - The forest description is replaced with a desert description and the page title becomes "Die Wüste".
  - Links to `runmodule.php` and `healer.php` are blocked (no module navs or healer).
  - The core "head for the section of forest..." texts are translated to "desert" via translation rows added at install (language `en`, schema `module-desert`). This needs the translation engine enabled.
  - Creatures are swapped for a random creature of the same level flagged as a desert creature. If one is found its health/attack/defense are multiplied by (0.1 + `expbonus`), i.e. 1.15x at default. If none is flagged, the enemy becomes a generic "Desert Warrior" with an "Ancient Sword" (normal stats).
  - Experience from these fights is multiplied by `expbonus` (default 1.05).
  - All random special events are disabled (chance set to 0).
- Admins mark creatures as desert creatures in the creature editor (creature pref `desertcreature`).

## Settings
| Setting | Description | Default |
|---|---|---|
| location | Where is the desert? | Oasis village name if `oasis` is active, else the main village |
| expbonus | Multiply exp gained by (0.8–1.25); also affects creature strength | 1.05 |

## Player preferences
None.

Creature prefs (`prefs-creatures`):
| Preference | Description | Default |
|---|---|---|
| desertcreature | This monster may appear in the desert? | 0 |

## Hooks
- `village` – adds "The Desert" nav in the desert city.
- `creatureencounter` – swaps in desert creatures and applies the exp/strength multiplier.
- `header-forest` – blocks healer and module navs, suppresses the normal forest text, switches the translation schema.
- `footer-forest` – sets the page title.
- `forest-desc` – prints the desert description.
- `collect-events` – zeroes the chance of all special events.

## Database & files
- Inserts three rows into `translations` at first install (not removed on uninstall).
- Reads `creatures` joined with `module_objprefs`.

## Notes
- `collect-events` fires for every event type, so while the player's location is the desert city, village and other events are disabled too, not just forest events.
- If `collect-events` is called with an empty list, `$events` is undefined and `$args` becomes null.
- The checks use the player's `location`, so in that city the normal forest is always the desert; the `location=wueste` URL parameter is only an extra trigger.
- `creaturelevel` is put into SQL unquoted, but it comes from the core, not the player.
