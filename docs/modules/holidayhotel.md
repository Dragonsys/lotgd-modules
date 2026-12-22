# Holiday Hotel

`classic-lotgd/holidayhotel.php` · **Category:** Village · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** drinks 1.1

## Summary
A generic, renameable version of the Goblin Hotel for any holiday town: a bar selling two novelty drinks that heal a little, add drunkenness and give a short attack buff. All names are settings.

## Resurrection compatibility
**Not planned for conversion.** I'm not offering holiday town modules on Resurrection Enhanced, and this hotel is one.

## What it does
Adds the inn (default "Igloo Inn") to the tavern section of the village nav in the configured village. The bartender wears a random one of four costumes. Unless the player's `drinks` drunkenness is above the max:
- **First drink** (default "Bloodbath", 5 gold): +20 drunkenness, HP ×1.07, "<name> Buzz" buff (10 rounds, attack ×1.02).
- **Second drink** (default "Corpse Cocktail", 10 gold): +30 drunkenness, HP ×1.15, "<name> Buzz" buff (10 rounds, attack ×1.04).

Both use the shared `buzz` buff slot. Without enough gold, the bartender frowns.

## Settings
| Setting | Description | Default |
|---|---|---|
| iname | Name of the inn | Igloo Inn |
| aname | Name of raspberry drink | Bloodbath |
| aprice | Cost of first drink | 5 |
| bname | Name of cherry coconut drink | Corpse Cocktail |
| bprice | Cost of second drink | 10 |
| suit1 | Bartender suit | frog |
| suit2 | Bartender suit | cat |
| suit3 | Bartender suit | monkey |
| suit4 | Bartender suit | panda |
| holidayhotelloc | Where the hotel appears | main village name |

## Player preferences
None (uses `drinks`' `drunkeness` pref).

## Hooks
- `changesetting` — follows a village rename.
- `village` — adds the nav in the configured village.

## Database & files
None.

## Notes
- Hardening: drunkenness is only checked on the menu page, so the drink ops never check it themselves and depend on the navigation to reach them.
- HP multipliers can push HP above max.
- Drink descriptions (raspberry with marshmallows, cherry-coconut) are hardcoded regardless of the configured names.
