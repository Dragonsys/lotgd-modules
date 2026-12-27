# Flawless Fight Cap

`classic-lotgd/flawlesscap.php` · **Category:** Forest · **Version:** 20050909 · **Author:** Sixf00t4, hints by XChrisX
**Requires:** None

## Summary
Limits how many flawless forest fight rewards (the extra turn for taking no damage) a player can earn per day.

## Resurrection compatibility
**Not planned for conversion.** A small tweak to the flawless-fight streak and its rewards, not worth a module of its own.

## What it does
- After a forest fight won without taking damage, counts it for the day. Once the player has `maxflaw` flawless wins today, further flawless wins get no reward; the battle code shows "You have already received the maximum flawless fight rewards for today." (via `$options['denyflawless']`).
- Counted once per fight even when fighting several monsters.
- Counter resets each new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxflaw | How many flawless wins allowed per day? | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| flaw | How many flawless wins today? | 0 |

## Hooks
- `battle-victory` — counts flawless forest wins and denies the reward past the cap.
- `newday` — resets the counter.

## Database & files
None.

## Notes
- Relies on the core honouring `$options['denyflawless']`.
- The info array has no `,title` header rows and defines `description` twice.
