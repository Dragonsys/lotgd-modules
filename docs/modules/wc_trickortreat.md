# Trick or Treat for Winter Castle, based on Haunted House

`classic-lotgd/wc_trickortreat.php` · **Category:** Winter · **Version:** 1.0 · **Author:** Kalazaar Incorporated, edited and cloned by KainStrider
**Requires:** None declared (reached only from `wintercastle`)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A winter re-skin of `trickortreathh`: in the Winter Castle the player knocks on a locked door and gets a random "Frosty Bite" (bad) or "Frosty Kiss" (good) from one of nine winter characters. Same harsh outcomes and no daily limit.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- Entered from `wintercastle` (second floor, "Knock on the Locked Door"); exit returns to `wintercastle&op=hauntedfloor2`. Each knock adds a news line.
- One of nine characters (settings `staff1`–`staff9`) appears, then a 50/50 roll:

| # | Bite | Kiss |
|---|---|---|
| 1 | Player dies | Weapon replaced by "The Gift", damage = `weapon` (21), value 0 |
| 2 | All gold lost, drunkenness 50 in `drinks`, attack ×0.5 for 25 rounds | Attack ×1.2 for 25 rounds |
| 3 | All gold lost, attack and defense ×0.75 for 25 rounds | Attack ×1.2 for 25 rounds, but all gold lost too |
| 4 | Lose `gold` (100) from the bank (or all of it); sent to the bank | Nothing |
| 5 | Mount buff removed | Attack ×1.35 for 25 rounds |
| 6 | Attack ×0.5 for 25 rounds | Attack ×1.5 for 25 rounds |
| 7 | –5 charm, news entry | +10 charm |
| 8 | Defense ×0.67 for 20 rounds | Next 30 forest victories give +`exp` (25) experience |
| 9 | Armor renamed "Loincloth!!!", armor value 0 | Defense ×2 for 10 rounds |

- **Village**: on every village page a `villagepercent` (10%) chance of "A strange door has appeared in the centre of the village." (decoration only; the link is commented out). This runs all year, not only when the Winter Castle is open.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagepercent | Percent chance of the door text in the village | 10 |
| staff1 … staff9 | Character names | Snowman, Snowwoman, Pixie, Winter Ghost, Mist Maiden, Fearless Frog, Winter Witch, Snowperson, Snow Neji |
| weapon | Attack of the "The Gift" weapon | 21 |
| gold | Bank gold taken by bite 4 | 100 |
| exp | Experience per forest fight for kiss 8 | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| experience | Forest victories left with bonus experience | – |

## Hooks
- `village-desc` – random door text.
- `village` – only adds the gate nav heading.
- `battle-victory` – grants the kiss-8 experience bonus in forest fights.

## Database & files
None. Writes the `drinks` module's `drunkeness` pref.

## Notes
- No daily limit, so +10 charm, the 21-damage weapon and buffs can be farmed, and the bad outcomes repeated.
- Kiss 3 wipes gold (copied from bite 3). Bite 5 uses `$playermount` without `global`.
- Uses the same buff names (`trick`, `protect`) as `trickortreathh`, so the two modules overwrite each other's buffs.
- Character names are declared as `int` settings although they are text.
