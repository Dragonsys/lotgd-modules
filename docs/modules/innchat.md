# Additional Inn Chat topics

`classic-lotgd/innchat.php` · **Category:** Inn · **Version:** 1.0 · **Author:** JT Traub (as a demo for Anpera)
**Requires:** None

## Summary
Adds extra topics to the inn's "people are talking about..." chatter, including a random player or training master. Purely cosmetic.

## What it does
Adds to the inn chatter topic list: a random unlocked player's name or a random master's name (each added twice, so more likely), "Frequently Asked Questions", "dwarf tossing", "YOU", the capital's name, "today's weather", and "the elementary discord of being". If no name is found it uses "loneliness in town".

## Settings
None.

## Player preferences
None.

## Hooks
- `innchatter` — appends the topics.
- `namechange`, `dragonkill` — invalidate the cached random name.

## Database & files
No tables. The random-name query is cached under data cache key `innchat-names` (when data caching is enabled).

## Notes
- Because the query is cached, the "random" name stays the same until the cache expires or is invalidated.
- Empty `innchat_runevent()` and `innchat_run()`.
