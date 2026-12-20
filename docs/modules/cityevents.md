# City Events

`classic-lotgd/cityevents.php` · **Category:** Village · **Version:** 0.0.1 · **Author:** MarcTheSlayer, original module by Sixf00t4
**Requires:** cityprefs 20070417
**Source:** Cities__cityevents_v0.0.1.zip from dragonprime-reborn.ca

## Summary
Atmosphere module that occasionally posts a random "/game" line (a dragon flies overhead, an imp scuttles past...) into the village chat. A per-city version of Sixf00t4's villageevents.

## What it does
- On each village page view, rolls 1..`howmuch`; if the result is below `basevalue`, one random line from the city's comment list is posted to that village's chat as a game message. With the defaults (2500 and 12) that is roughly a 0.44% chance per page view.
- Comment lines support `%A` (player name), `%B` (weapon), `%C` (armour), and pronoun codes `%s`, `%p`, `%o`, filled in for the player who triggered it.
- Each city has its own frequency and list, edited through the cityprefs editor.
- **Install**: writes the default settings and 13 default lines to every valid location. If the old villageevents module is active, its settings are copied over and villageevents is deactivated and uninstalled automatically.

## Settings
None (only a readme note).

## Player preferences
None.

City preferences (`prefs-city`):

| Preference | Description | Default |
|---|---|---|
| howmuch | How often events occur: 1500 (a lot) / 2000 / 2500 / 3000 (seldom) | 2500 |
| basevalue | Base value; an event occurs when rand(1, howmuch) < base value | 12 |
| comments | Custom commentary, one line per event | (empty; filled at install) |

## Hooks
- `village`: rolls and posts the chat line.

## Database & files
Inserts rows into `commentary` (author 0). Uses module objprefs; includes `modules/cityprefs/lib.php`.

## Notes
- The help text swaps the pronoun labels: in code `%s` gives him/her (objective), `%p` his/her and `%o` he/she.
- Installing it silently uninstalls villageevents if that module is active.
- Has an empty `run()` function.
