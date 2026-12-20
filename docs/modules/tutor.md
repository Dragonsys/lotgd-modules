# In-game tutor

`classic-lotgd/tutor.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Booger & Shannon Brown & JT Traub
**Requires:** None

## Summary
Eibwen the imp, a help system for brand-new characters. Shows boxed tips during the first days of a new character's first life (no dragon kills, age under 11), plus a "Help Me, I'm Lost!" page. Players can turn it off.

## What it does
Only active while the player has 0 dragon kills, is younger than 11 game days, and has not turned it off.
- **New day (age 0-1)**: if no race is chosen, suggests the active core races (Troll, Elf, Human, Dwarf); if no specialty, suggests the active core specialties (Dark Arts, Mystical Powers, Thieving Skills).
- **Village**: first matching tip: buy a weapon (no weapon and 48+ gold on hand), withdraw gold for a weapon (48+ counting the bank), the same two for armor, visit the forest (no experience yet), or challenge your master (level 1 with 100+ experience and not yet seen the master).
- **Forest**: tells the player to go shopping if they can afford a weapon or armor, or a one-time "fight monsters, heal, read the FAQ and MoTD" tip per day.
- **Forest battles**: warns when the enemy is a higher level than the player and suggests running.
- Adds "Help Me, I'm Lost!" to the village gate nav, leading to a spoiler-light help page (stats bars, gems, inn, travel, shops, the dragon, petitions).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_ignore | Turn off the tutor help? (player-editable in Preferences) | No |
| seenforest | Has the player seen the forest instructions | No |

## Hooks
- `everyheader-loggedin`: shows the new-day, village and forest tips depending on the page script.
- `newday`: resets `seenforest`.
- `village`: adds the help link.
- `battle`: higher-level enemy warning.

## Database & files
None. Includes its own CSS for the tip box.

## Notes
- The `battle` case has no `break` and falls through into the header code; it then stops because the battle args have no `script` key (harmless).
- The race/specialty name variables are only set when each module is active, so missing ones are undefined (PHP notices).
- The help page text says Eibwen was created by "the Central staff"; edit it if that is wrong for your server.
