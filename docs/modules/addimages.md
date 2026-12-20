# Add Images

`classic-lotgd/addimages.php` · **Category:** PQcomp · **Version:** 1.13 · **Author:** Lonny Luberts
**Requires:** None (uses the `drinks` module's `drunkeness` pref if present)
**Source:** addimages98.zip from dragonprime-reborn.ca

## Summary
Shows a centred picture at the top of common locations (village, inn, forest, gardens, etc.), with a separate "drunk" picture when the player is drunk. You must supply the images yourself.

## What it does
- For each enabled location, outputs `<IMG SRC="images/<hook>.gif">`. If the player's `drunkeness` pref in `drinks` is 50 or more, `<hook>drunk.gif` is used instead.
- Players can turn the pictures off with their `user_addimages` pref.
- Install: put your own GIFs in the game's `images/` folder with these names: village-desc, dragonkill, forestsearch, gardens, graveyard, gypsy, inn-desc, lodge, newday, rock, stables-desc (each with a `…drunk.gif` variant).

## Settings
| Setting | Description | Default |
|---|---|---|
| village-desc / village-descdrunk | Village image on | No |
| dragon / dragondrunk | Dragon image on | No |
| forest / forestdrunk | Forest image on | No |
| gardens / gardensdrunk | Gardens image on | No |
| graveyard / graveyarddrunk | Graveyard image on | No |
| gypsy / gypsydrunk | Gypsy image on | No |
| inn-desc / inn-descdrunk | Inn image on | No |
| lodge / lodgedrunk | Lodge image on | No |
| newday / newdaydrunk | New day image on | No |
| rock / rockdrunk | Rock image on | No |
| stables-desc / stables-descdrunk | Stables image on | No |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_addimages | Display location images | Yes |

## Hooks
`village-desc`, `dragonkill`, `forestsearch`, `gardens`, `graveyard`, `gypsy`, `inn-desc`, `lodge`, `newday`, `rock`, `stables-desc`: each outputs that location's image when its setting is on.

## Database & files
None. No images are included.

## Notes
- The on/off check uses the hook name as the setting name. The hooks `dragonkill` and `forestsearch` do not match the settings `dragon` and `forest`, so the dragon and forest images can never be turned on.
- The `…drunk` settings are never read. Only the plain setting is checked, and the drunk picture is picked automatically.
