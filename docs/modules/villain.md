# The Villain's Cave

`classic-lotgd/villain.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Christian Rutsch, inspired by Talisman, improved by Elessa
**Requires:** None
**Source:** villain.zip from dragonprime-reborn.ca

## Summary
A forest and travel event where the player is knocked out and wakes up tied to a table in the cave of Balufac, a would-be world ruler who explains his evil plan. The outcome ranges from a big experience reward to death.

## What it does
- Event in the forest (chance `forest`, default 100) and while travelling (chance `travel`, default 100).
- The intro text depends on whether the player was searching for thrills/suicide or cautiously; then **Continue**.
- In the cave, one of four outcomes (1 in 4 each):
  1. **Loose bonds**: escape while he talks; lose 1 forest turn.
  2. **Challenge him**: press the self-destruct button; gain the larger of 500 or 1-5% of current experience, plus a news line.
  3. **Villagers free you**: lose 1-3 charm; if the player has no charm, they give the villagers all their gold instead; if they also have no gold, a news line mocks them.
  4. **He succeeds**: the player dies, loses all gold on hand and 10% experience.

## Settings
| Setting | Description | Default |
|---|---|---|
| forest | Base chance in forest | 100 |
| travel | Base chance during travel | 100 |

## Player preferences
None.

## Hooks
- Event hooks `forest` and `travel`.

## Database & files
None.

## Notes
- Outcome 1 can take turns below 0.
- The intro reads the search `type` from the URL and overwrites the event's `$type` parameter; the "in the depth of the forest" text never shows because it compares that value with `"forest"`.
