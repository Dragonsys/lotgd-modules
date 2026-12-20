# Poke

`classic-lotgd/poke.php` · **Category:** General · **Version:** 0.10 · **Author:** Josh Elwell - Sanctum, from an idea by Eragonlive.com
**Requires:** None
**Source:** poke.zip from dragonprime-reborn.ca

## Summary
Adds a "Poke User" link to player bios that sends the target a "You have been poked" mail. Limited per day; optional poke counter in bios.

## Resurrection compatibility
**Not planned for conversion.** Only flavour or a joke, with no gameplay.

## What it does
- **Bio** nav "Poke User". Poking sends a system mail from the poker and increases the target's "been poked" count.
- Limits: `maxpokes` per day (default 5), cannot poke the same person again while they are in the last `maxpokes` people poked, cannot poke yourself (trying adds a news line).
- **Bio stat** "Times Been Poked" if `timespoked` is on.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxpokes | Pokes per day | 5 |
| timespoked | Show times poked in bio | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| poked | Pokes made today | 0 |
| pokinghistory | Last players poked (serialized, view only) | (empty) |
| beenpoked | Times poked | 0 |

## Hooks
- `bioinfo`: poke nav.
- `newday`: clears daily pokes.
- `biostat`: poke count.

## Database & files
None.

## Notes
- Does not check that the target account exists; the id comes from the bio link.
