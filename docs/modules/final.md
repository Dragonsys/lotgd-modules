# Finalna walka ze Smokiem (Final Dragon Fight)

`classic-lotgd/final.php` · **Category:** Ciuf · **Version:** 0.1.0 · **Author:** Ciuf
**Requires:** None
**Source:** lotgd-archivist/smok (modules)

## Summary
A stub for an end-game fight against "The Final Green Dragon" from the Polish "smok" server. Nothing links to it and the texts are placeholders, so it has no effect on a normal game.

## Resurrection compatibility
**Not planned for conversion.** An unfinished Polish stub: nothing links to it and its texts are placeholders.

## What it does
- The run page (if something linked to it) sets up a level 180 dragon (attack 450, defence 250, 3000 HP, passed through the core `buffdragon` hook) with a placeholder "epic text" and a "Defend yourself!" nav.
- Win or lose, the player goes to a "waiting room" (`op=after`): the `after` pref is set, a commentary area (section `poczekalnia`) is shown, and the only navs are Logout and, for infinite-days staff, New Day. No reset or reward actually happens.
- With `dev` on (default) every page also shows [DEV] navs to restart the fight, jump to the waiting room and return to the village.

## Settings
| Setting | Description | Default |
|---|---|---|
| dev | Developer version (shows [DEV] navs) | Yes |
| dk_needed | Boss kills needed to trigger the fight | 500 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| after | Player finished the dragon fight and waits in the waiting room | No |

## Hooks
None (install registers no hooks).

## Database & files
None.

## Notes
- `dk_needed` and the `after` pref are never checked; there is no trigger.
- Texts are Polish placeholders, partly rude ("Hehe, frajer").
