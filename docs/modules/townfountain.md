# Town Fountain

`classic-lotgd/townfountain.php` · **Category:** Village · **Version:** 1.1 · **Author:** Eth
**Requires:** None (optional: odor/bathhouse module)
**Source:** townfountain.zip from dragonprime-reborn.ca

## Summary
A small fountain in one village where players can toss a coin for a wish, chat, or splash around once a day. Mostly flavour with small chances of a forest fight or gem.

## What it does
- In the village set by `fountainloc` (default the capital), the description gets a "[visit it]" link.
- **Toss Coin In** (once per day, needs at least 1 gold): costs 1 gold; roll 1–10: 10% chance of +1 forest fight, 10% chance of +1 gem, otherwise flavour text.
- **Talk with Others**: commentary section `townfountain` (listed in moderation as "Village Fountain").
- **Jump In** (once per day): sets the player's spirits to 2, lowers the `odor` module's odor by `cleanup` points if that module is active, and has a 1 in 5 chance of a news line.
- Daily flags reset on new day; the location follows a rename of the capital.

## Settings
| Setting | Description | Default |
|---|---|---|
| fountainloc | Where the fountain appears | capital village name |
| cleanup | Odor points removed for jumping in the fountain | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| tossedcoin | Tossed coin today | 0 |
| splashedaround | Played in fountain today | 0 |

## Hooks
- `village-desc` – fountain link in the chosen village.
- `newday` – resets daily flags.
- `moderate` – registers the commentary section.
- `changesetting` – follows a rename of the capital.

## Database & files
None. `modules/townfountain/readme.txt` has standard install steps only.

## Notes
- Odor can be pushed below 0.
- Reads an undefined `fountaingold` setting (unused).
