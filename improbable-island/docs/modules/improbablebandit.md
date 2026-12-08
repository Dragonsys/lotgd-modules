# Improbable Bandit

`improbable-island/modules/improbablebandit.php` · **Category:** Inn · **Version:** 0.1 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A one-armed bandit slot machine in the inn that takes and pays out cigarettes (Improbable Island's name for gems). It uses only stock core features and would run on a stock 1.1.x server unchanged.

## What it does
- Inn nav **One-armed Bandit** shows the machine and its payout table.
- **Play** costs 1 gem. Three reels each roll 1–`reelrange` and map the roll to a symbol using the range settings (SpiderKitty, Chainsaw, Improbability Drive, Doktor Improbable, KittyBike, Diseased Lung).
- Payouts (in gems): SpiderKitty on reel 1 only = 1; on reels 1 and 2 = 2; three SpiderKitties = 4; three Chainsaws = 6; three Improbability Drives = 10; three Doktor Improbables = 25; three KittyBikes = 50; three Diseased Lungs = 100.
- Payout steering: the machine tracks total plays and gems paid out. If the actual payout % is more than 5 points below `desiredpayout` (90), reel 3 is forced to match reel 2; if more than 5 points above, reel 1 is forced to Diseased Lung (which kills every payout except three Diseased Lungs).
- The player can play again repeatedly until out of gems.

## Settings
| Setting | Description | Default |
|---|---|---|
| reelrange | Range of the reels | 1100 |
| spiderkittychance | SpiderKitty range (roll below this) | 300 |
| chainsawchance | Chainsaw range start | 550 |
| improbabilitydrivechance | Improbability Drive range start | 750 |
| doktorimprobablechance | Doktor Improbable range start | 900 |
| kittybikechance | KittyBike range start | 1000 |
| diseasedlungchance | Diseased Lung range start | 1050 |
| spiderkittysmallprize | Prize for one SpiderKitty | 1 |
| spiderkittymedprize | Prize for two SpiderKitties | 2 |
| spiderkittylargeprize | Prize for three SpiderKitties | 4 |
| chainsawprize | Prize for three Chainsaws | 6 |
| improbabilitydriveprize | Prize for three Improbability Drives | 10 |
| doktorimprobableprize | Prize for three Doktor Improbables | 25 |
| kittybikeprize | Prize for three KittyBikes | 50 |
| diseasedlungprize | Prize for three Diseased Lungs | 100 |
| desiredpayout | Desired payout percentage | 90 |
| actualpayout | Actual payout so far (statistic) | 0 |
| timesplayed | Times the machine has been played (statistic) | 0 |
| moneywon | Total gems paid out (statistic) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| reel1symbol | Where reel 1 last stopped | SpiderKitty |
| reel2symbol | Where reel 2 last stopped (label says "Reel one") | SpiderKitty |
| reel3symbol | Where reel 3 last stopped (label says "Reel one") | SpiderKitty |

## Hooks
- `inn` – adds the One-armed Bandit nav.

## Database & files
No tables.

## Notes
- Rolls from `spiderkittychance` up to `chainsawchance` (300–549 by default) set no symbol, so that reel keeps whatever it showed on the player's previous spin. This makes repeated matches more likely than the ranges suggest.
- The machine's on-screen payout table says three Doktor Improbables pay 20, but the default setting pays 25.
- The pref descriptions for reels 2 and 3 are copy-paste labelled "Reel one".
