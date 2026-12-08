# Watcher Quests

`improbable-island/modules/watcher_quests.php` · **Category:** The Watcher · **Version:** 2009-07-04 · **Author:** Dan Hall
**Requires:** None declared (uses alternativeresurrect)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A short chain of story scenes about The Watcher, Improbable Island's game-master character, triggered as the player progresses. It is Improbable Island lore (outposts, cigarettes, the FailBoat) and mails from a hard-coded account id.

## What it does
- **Plot point 1:** on reaching level 3, the next village visit redirects to a scene in The Watcher's control room. One-time.
- **Plot point 2:** with 3+ dragon kills and more than 1 gem, the next village visit redirects to a scene that costs 1 gem (cigarette). One-time.
- **Plot point 3:** in the `mausoleum` (the afterlife / FailBoat) with 5+ dragon kills and point 2 done, the player can ask about The Watcher's turtleneck. This resurrects the player (resurrections +1, full HP), restores buffs saved by the alternativeresurrect module, and returns them to `shades.php`.
- **Plot point 3a:** on the next village visit after point 3, the player gets a "Thank You" mail from account id 3517. Point 3a unlocks the strangerintro scene.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| plotpoint1 | Has seen the first plot point | 0 |
| plotpoint2 | Has seen the second plot point | 0 |
| plotpoint3 | Has asked The Watcher about her turtleneck | 0 |
| plotpoint3a | Has received the letter from The Watcher | 0 |

## Hooks
- `village` – redirects to plot points 1 and 2, sends the 3a letter.
- `mausoleum` – offers plot point 3.

## Database & files
None.

## Notes
- The mail sender id 3517 is specific to the Improbable Island database; change it on another server.
- Reads and clears the `bufflist` pref of the alternativeresurrect module.
