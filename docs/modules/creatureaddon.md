# Creature Addon

`classic-lotgd/creatureaddon.php` · **Category:** General · **Version:** 1.1 · **Author:** Billie Kennedy
**Requires:** None
**Source:** creatureaddon.zip from dragonprime-reborn.ca

## Summary
Adds per-creature extras in the creature editor: bonus hit points, attack, defence and gold, a description and an image shown when the creature is encountered, and an intended gem-drop chance (which does not work).

## Resurrection compatibility
**Not planned for conversion.** Its gem-drop chance does not work, and the rest only adds small extras to creatures.

## What it does
- When a creature with these prefs is encountered, its gold, health, attack and defence are increased by the configured amounts.
- If an `image` is set, it is shown centered (from the game's `images/` folder); if a `description` is set, it is printed below.
- On victory, players below level 15 are supposed to have a `gemchance`% chance of an extra gem with the creature's `gemmessage` — but see Notes.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showimages | Show creature images (and descriptions) during combat | 0 |

Creature preferences (`prefs-creatures`):

| Preference | Description | Default |
|---|---|---|
| addhit | Hit points to add | 0 |
| addattack | Additional attack | 0 |
| adddefense | Additional defence | 0 |
| addgold | Additional gold | 0 |
| gemchance | Chance of finding an extra gem (0–100) | 0 |
| gemmessage | Message shown when a gem is found | (empty) |
| description | Full creature description | (empty) |
| image | Image file name in the root `images/` folder | (empty) |

## Hooks
- `creatureencounter` – adds stat bonuses, shows image and description.
- `battle-victory` – the (broken) gem drop.

## Database & files
No tables. Images must be placed by the admin in the game's `images/` directory.

## Notes
- The gem drop reads `get_module_setting("gemchance")`, but `gemchance` is a creature pref, not a module setting, so it is always 0 and no gem is ever awarded.
- The `user_showimages` player pref is never checked; images and descriptions are always shown.
- `creatureaddon_run()` (a description popup) uses an undefined global `$args` and nothing links to it; it is dead code.
- The description is passed to `output()` as the format string, so a `%` in it can break the text.
