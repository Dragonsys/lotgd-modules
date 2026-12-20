# Jail Tease

`classic-lotgd/jailinator.php` · **Category:** Forest Specials · **Version:** 3.0 · **Author:** DaveS
**Requires:** None
**Source:** jailinator.zip from dragonprime-reborn.ca

## Summary
A joke forest event: a retired sheriff offers to jail any player for a day, but if the player names someone, the sheriff only reports the attempt in the news and the player loses alignment. Walking away gains alignment.

## Resurrection compatibility
**Not planned for conversion.** Needs the `jail` system, which is not converted.

## What it does
- Forest special event with weight 25, at most once per game day (the `jailtried` pref blocks it after it has fired).
- The sheriff (name from `staffname`) offers to jail someone. Choices:
  - **Leave** – player gains `aligngain` alignment (default 2).
  - **Yes! I want to jail!** – a name search form (fuzzy match, up to 100 results ordered by level). Picking a player gives a news line "X tried to get Y jailed for a day", and the player loses `alignloss` alignment (default 5). Nobody is actually jailed.
- `jailtried` is reset on each new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| staffname | Name of staff encountered | Sheriff Matlock |
| alignloss | Alignment points lost for attempting a jail | 5 |
| aligngain | Alignment points gained for not jailing | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| jailtried | Had a chance to jail someone this newday? | 0 |

## Hooks
- `newday` – clears `jailtried`.
- Event hook `forest` – chance 25, or 0 if already seen today.

## Database & files
Reads `accounts` for the name search. Writes the `alignment` pref of the alignment module.

## Notes
- Uses the `alignment` module's pref without declaring it as a requirement; without that module the alignment change is just stored under an inactive module.
- **Security:** the search name comes from POST and is put into `name LIKE '$search'` without escaping, so it is SQL-injectable (a read-only SELECT whose rows are printed back, so data can be leaked with UNION).
- After picking a target, `specialinc` is cleared but no navigation is added; the page relies on core's default forest return.
