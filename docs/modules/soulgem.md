# Soul Gems

`classic-lotgd/soulgem.php` · **Category:** Graveyard Specials · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None

## Summary
A tiny, purely beneficial graveyard event: a dead player finds a glowing gem that grants an extra grave fight and a little favor.

## Resurrection compatibility
**Not planned for conversion.** A tiny graveyard event that only gives an extra grave fight and a little favor.

## What it does
- Graveyard special event (chance 100 relative to other graveyard events).
- The player gets +1 grave fight (torment) and +1-5 favor with the death overlord. No choices.

## Settings
None.

## Player preferences
None.

## Hooks
- `graveyard` (event hook, chance 100): the gem find.

## Database & files
None.

## Notes
- Does not set `specialinc`, so the event is one page with no follow-up.
- `soulgem_dohook` and `soulgem_run` are empty.
