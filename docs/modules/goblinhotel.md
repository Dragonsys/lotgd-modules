# Goblin Hotel

`classic-lotgd/goblinhotel.php` · **Category:** Village · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** drinks 1.1

## Summary
A Halloween-themed bar in a village selling two cheap novelty drinks that heal a little, add drunkenness and give a short attack buff.

## Resurrection compatibility
**Not planned for conversion.** I decided to leave Halloween modules out of Resurrection Enhanced, and this bar is one of them.

## What it does
Adds "The Goblin Hotel" to the tavern section of the village nav in the configured village. The bartender (randomly costumed) offers drinks unless the player's `drinks` drunkenness is above the `drinks` module's max:
- **Bloodbath** (default 5 gold): +20 drunkenness, HP ×1.07, buff "Bloodbath Buzz" (10 rounds, attack ×1.02).
- **Corpse Cocktail** (default 10 gold): +30 drunkenness, HP ×1.15, buff "Corpse Cocktail Buzz" (10 rounds, attack ×1.04).

Both buffs use the shared `buzz` buff slot, so they replace each other and other `buzz` buffs. If the player lacks the gold, the bartender frowns.

## Settings
| Setting | Description | Default |
|---|---|---|
| price | Cost per Bloodbath drink | 5 |
| cprice | Cost per Corpse Cocktail | 10 |
| goblinhotelloc | Where the hotel appears | main village name |

## Player preferences
None (uses the `drinks` module's `drunkeness` pref).

## Hooks
- `changesetting` — follows a village rename.
- `village` — adds the nav in the configured village.

## Database & files
None.

## Notes
- Hardening: drunkenness is only checked on the menu page. The drink ops don't check it again and depend on the links that lead to them.
- HP multipliers can push HP above max.
- `$city` (Ghost Town name) is read but never used.
