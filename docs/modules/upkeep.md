# Dwelling Upkeep

`classic-lotgd/upkeep.php` · **Category:** Dwellings · **Version:** 20061009 · **Author:** Sixf00t4
**Requires:** dwellings 20060105
**Source:** Dwellings__dwellings0.zip from dragonprime-reborn.ca

## Summary
Makes dwelling owners pay regular maintenance (turns, gold and gems) on their dwellings. Owners who keep up see the dwelling's value rise; owners who do not see it fall and can eventually lose the dwelling.

## What it does
- Per dwelling type (set in the dwellings type editor): every `upkeepdays` game days (default 12) is a cycle. In each cycle the owner must invest `upkeepturns` turns (5), `upkeepgold` gold (150) and `upkeepgems` gems (2).
- In the dwelling's management page a "Dwellings Upkeep" table shows days left in the cycle and how much has been invested, with links to invest the remaining turns, gems or gold in one click (only shown if the player has enough).
- On the owner's new day the cycle counter advances. When a cycle ends:
  - **Kept up**: the dwelling's gold value rises by `upkeepgoldgain` (25) and gem value by `upkeepgemsgain` (1), but not above the type's purchase price.
  - **Not kept up**: gold value drops by `upkeepgoldloss` (350) and gem value by `upkeepgemsloss` (5). If neither can drop without going to 0 or below, the dwelling is repossessed: owner cleared, keys cleared, and status set to `repo` (4 = abandoned, 5 = for sale).
- Other modules can change the verdict through the `upkeep-newday` hook.
- Individual dwellings can be marked `exempt`. Counters are reset when a dwelling is sold.

## Settings
| Setting | Description | Default |
|---|---|---|
| repo | What happens when the owner fails to keep up (4 Abandon it, 5 Put it up for sale) | 5 |

## Player preferences
None. Per dwelling type (`prefs-dwellingtypes`):

| Preference | Description | Default |
|---|---|---|
| useupkeep | Require upkeep for this type | 1 |
| upkeepdays | Game days per upkeep cycle | 12 |
| upkeepturns | Turns required per cycle | 5 |
| upkeepgold | Gold required per cycle | 150 |
| upkeepgems | Gems required per cycle | 2 |
| upkeepgoldloss | Gold value lost on a failed cycle | 350 |
| upkeepgemsloss | Gem value lost on a failed cycle | 5 |
| upkeepgoldgain | Gold value gained on a kept cycle | 25 |
| upkeepgemsgain | Gem value gained on a kept cycle | 1 |

Per dwelling (`prefs-dwellings`): `upkeepturns`, `upkeepgold`, `upkeepgems`, `upkeepdays` (amounts invested and days passed this cycle), `exempt` (0).

## Hooks
- `newday`: runs the cycle for every dwelling the player owns (status 1).
- `dwellings-management`: shows the upkeep table and invest links.
- `dwellings-sold`: resets the counters.

## Database & files
Updates the dwellings module's `dwellings` and `dwellingkeys` tables. Provides the `upkeep-newday` hook.

## Notes
- If a player owns an exempt dwelling, `return $args` inside the loop stops processing, so their other dwellings after it in the result are skipped that day.
- Cycles only advance when the owner logs in for a new day; inactive owners do not lose value.
- The invest step trusts the amount in the link and never rechecks the player's turns, gold or gems, so it counts on the link only being shown when affordable.
