# Skronky Pot

`classic-lotgd/skronkypot.php` · **Category:** Village · **Version:** 0.1 · **Author:** Dan Hall
**Requires:** None
**Source:** skronkypot0.zip from dragonprime-reborn.ca

## Summary
A crude-humour village gag (from Improbable Island): players cough phlegm into a bucket kept by two midgets for a little gold each time. Whoever overfills the shared bucket knocks it over and loses all charm.

## Resurrection compatibility
**Not planned for conversion.** A crude gag.

## What it does
- **Skronky Pot** link in the fight section of the village set by `skronkylair`. The first visit shows a long introduction.
- **Hack your phlegm** pays `reward` gold (default 25; the text calls it "Req") and adds 1 to the shared pot contents. Up to about `maxdailyhacks` times per day (default 10), reset at new day.
- When the contents exceed `capacity`, the pot tips over on that player: a long gross-out text and charm set to 0 (they still get the gold). The pot is then emptied and given a new random capacity of 0-100.

## Settings
| Setting | Description | Default |
|---|---|---|
| capacity | Capacity of the pot | 200 |
| reward | Gold given per hack | 25 |
| contents | Current contents of the pot | 0 |
| skronkylair | Where the pot appears | game's village name |
| maxdailyhacks | Max contributions per player per day | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| dailyhacks | Contributions today | 0 |
| skronkyvirgin | First visit flag | 1 |

## Hooks
- `village`: pot link.
- `newday`: resets `dailyhacks`.
- `changesetting`: follows a village rename.

## Database & files
None.

## Notes
- The "pot is getting full" warning reads `capacity`/`contents` with `get_module_pref` instead of `get_module_setting` (always empty) and its comparison is inverted, so the warning never works as intended.
- The daily limit check uses `>` / `<=`, so players get `maxdailyhacks + 1` hacks per day.
- Free gold every day with only a shared, mostly random charm risk; text is deliberately vulgar.
