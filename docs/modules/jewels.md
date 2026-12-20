# Jewels By Kiara

`classic-lotgd/jewels.php` · **Category:** Village · **Version:** 1.0 · **Author:** Cassandra & RPGSL - based on Mystie's Sweet Shop by Chris Vorndran
**Requires:** None
**Source:** jewels.zip from dragonprime-reborn.ca

## Summary
A village jewel shop: players buy jewels for gold and get a random bonus of hitpoints, forest turns or gems. It also has a chat room and a prank that "dumps diamond dust" on another online player.

## What it does
- "Jewels By Kiara" appears in the market section of the village set by `jewelsloc`.
- **Buying**: six jewels (pearls, emeralds, rubies, sapphires, opals, diamonds) priced by settings; a jewel is only offered if the player can afford it, up to `times` purchases a day. Each purchase gives one random reward. The size scales with price: `rewardmod = cost / hitpointsmod` (pearls: 100/50 = 2).
  - 1 in 15 each: HP +rewardmod+5/10/15/20/25 (can exceed max HP).
  - Turns +(rewardmod/`turnsmod`)+1..5.
  - Gems +(rewardmod/`gemsmod`)+1..5.
- **Stopper** (`stopq`): if on, the bigger turn/gem rolls set a 2–4 day "stopped" state. While stopped, purchases only roll small HP or turn rewards. The counter goes down each new day.
- **Talk Amongst Others**: commentary section `jeweltalk`.
- **Cause Some Mischief**: up to `hital` times a day, lists online players in the same village and lets the player dump diamond dust on one random one. It adds a news line, and the victim sees a "Special Event" message on their next page.
- Purchase and prank counters reset on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| times | How many times per day | 3 |
| hital | How many times to pour | 5 |
| stopq | Does the stopper exist | 0 |
| pearlcost | Cost of pearls in gold | 100 |
| emercost | Cost of emeralds in gold | 100 |
| rubycost | Cost of a ruby in gold | 200 |
| saphcost | Cost of a sapphire in gold | 300 |
| opalcost | Cost of an opal in gold | 300 |
| diacost | Cost of a diamond in gold | 400 |
| hitpointsmod | Cost divisor giving the HP reward modifier | 50 |
| turnsmod | Divisor of the HP modifier for turns | 2 |
| gemsmod | Divisor of the HP modifier for gems | 4 |
| rewardmod | Internal, last computed reward modifier (hidden) | 1 |
| jewelsloc | Where the shop appears | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hit | Pranks done today | 0 |
| used | Purchases today | 0 |
| stopped | Stopper active | 0 |
| stop | Days left for stopper (0–3) | 0 |
| event | Pending prank message to show | (empty) |

## Hooks
- `village` – shop nav in the market section.
- `newday` – counts down the stopper and resets the daily counters.
- `everyhit` – shows and clears a pending prank message.
- `moderate` – adds the chat to the moderation list.
- `changesetting` – follows a village rename.

## Database & files
Reads `accounts` for the prank. Commentary section `jeweltalk`. `jewels/readme.txt` has only standard install steps.

## Notes
- Rewards are generous for the price: with defaults even pearls (100 gold) can give 1–5 gems.
- `rewardmod` is stored as a global module setting on each purchase instead of a local variable, so two players buying at once could get each other's modifier.
- The `moderate` hook registers key `jewelstalk` but the chat section is `jeweltalk`, so moderation lists the wrong section.
- Dead/undefined variables (`$counter`, `$menusel`). The prank queries the whole `accounts` table each time.
