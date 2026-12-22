# Liver Cirrhosis

`classic-lotgd/cirrhosis.php` · **Category:** General · **Version:** 1.12 · **Author:** SexyCook
**Requires:** drinks 1.1
**Source:** cirrhosis.zip from dragonprime-reborn.ca

## Summary
A long-term consequence for heavy drinking at the inn (drinks module): accumulated drunkenness can give the player cirrhosis, which slowly eats max hitpoints until a donor liver is found or bought from a shady dealer in the forest.

## What it does
- **New day**: the player's current `drunkeness` (from drinks) minus `selfheal` (default 25), if positive, is added to the `cirrhosis` counter.
- Once the counter reaches `getcirrhosis` (default 1000), each new day has a `randomcirr`% chance (default 50) to start the illness: the player loses 1 permanent max HP (never below level × 10).
- While ill, every new day costs another permanent max HP (same floor). When max HP drops to or below level × `minmaxhp` + DK × 5, a free donor is found: the player spends the day in surgery (turns set to 0) and the illness and counter are cleared.
- **Forest**: while ill, once per day, Louis the gangster appears with a "Talk to Louis" link. Talking (marks him met for the day) gives one of five random outcomes:
  1. Fresh liver for `goldcost` × level gold and `gemcost` × level gems (defaults 1000 and 2 per level).
  2. Liver at 130% of that price.
  3. Rotting liver at 60% of the price.
  4. Sold out, come back tomorrow.
  5. Mugged: all gold and gems lost, −1 max HP (floor level × 10), HP set to 1.
- If the player can pay, "Take the liver!" leads to surgery: 1 in 10 the player dies (gold, gems and HP set to 0, sent to the shades); otherwise the price is paid and they recover. In both cases turns are set to 0 and the illness is cured.

## Settings
| Setting | Description | Default |
|---|---|---|
| getcirrhosis | Minimum accumulated drinking to get cirrhosis | 1000 |
| randomcirr | Chance (%) per new day of catching it once the minimum is reached | 50 |
| selfheal | How much the liver repairs itself each day | 25 |
| minmaxhp | Multiplier of level for the max HP at which a free donor is found (plus DK × 5) | 10 |
| goldcost | Liver price in gold × player level | 1000 |
| gemcost | Liver price in gems × player level | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| cirrhosis | Cirrhosis counter | 0 |
| suffered | Whether the player has cirrhosis | 0 |
| metlouis | Has met Louis today | 0 |

## Hooks
- `newday` (priority 1): updates the counter, starts or progresses the illness, finds a free donor.
- `forest`: Louis's link and description while ill.

## Database & files
Reads the `drunkeness` pref of the drinks module. No tables.

## Notes
- **Bug:** in the payment code all three price cases are written as `case 1`, so only the normal-price liver is charged; the 130% (type 2) and 60% (type 3) livers are free.
- The `operate` step does not check gold and gems again; it trusts that the link is only shown when the player can pay.
- The death outcome sets hitpoints to 0 but does not set `alive` to false before sending the player to `shades.php`.
- Calls `require_once("common.php")` at file load, which is unusual for a module but harmless.
