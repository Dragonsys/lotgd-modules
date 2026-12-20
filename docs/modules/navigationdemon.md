# Navigation Demon

`classic-lotgd/navigationdemon.php` · **Category:** General · **Version:** 1.1 · **Author:** CortalUX
**Requires:** None
**Source:** navigationdemon.zip from dragonprime-reborn.ca

## Summary
A self-service "fix my navs" tool. When a page ends with no navigation links, players get a free link that returns them to their village; optionally they can also pay gold to escape a stuck special event in the village or forest.

## What it does
- On every page, if there are no navs, a "Summon the Navigation Demon!" link is printed below the content. Following it shows a humorous text, clears `specialinc`, `specialmisc` and `badguy`, and gives a village link.
- If `price` > 0 and the player has that much gold, and the current page is village.php or forest.php while `specialinc` or `specialmisc` is set, an "Extra Info / Navigation" stat links to a paid version that takes `price` gold and does the same reset.
- Counts uses in the `times` pref.

## Settings
| Setting | Description | Default |
|---|---|---|
| price | Price to fix navigation (0 turns the paid option off) | 1500 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| times | Times the demon has been summoned | 0 |

## Hooks
- `everyfooter`: free link when there are no navs.
- `charstats`: paid link during a village/forest special.

## Database & files
None. Readme in `modules/navigationdemon/readme.txt`.

## Notes
- The paid option also clears `badguy`, so it lets a player abandon a special-event fight (and any pending penalty) for gold.
- Install/uninstall print status messages.
