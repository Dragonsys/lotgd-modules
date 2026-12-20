# Town Finance System

`classic-lotgd/townfinance.php` · **Category:** General · **Version:** 2.0 · **Author:** Sneakabout
**Requires:** taxation 1.0 (by Sneakabout); uses the `election` module for the leader
**Source:** taxelectfin98.zip from dragonprime-reborn.ca

## Summary
Adds a City Hall to the village with a town treasury fed by taxes. Ordinary players can look up tax information, petition the elected leader, protest or support them and talk in an audience chamber; the leader gets an office to set tax rates, make proclamations, claim expenses and grant alms.

## What it does
- **Village**: "City Hall" link; shows the current proclamation (in the name of the leader from the `election` module) and protest crowds when `protesttotal` is 20+ or -20 or lower.
- **City Hall** (non-leaders):
  - **Find Current Tax Status**: costs `taxrequestfee` gold (550; the treasury nets fee minus `taxrequestcost` 500). Shows either the tax code (rates and allowances from `taxation`) or the player's own taxed total and whether there are "anomalies" (tax avoidance).
  - **Petition the Leader**: free for the player; sends the leader a system mail and costs the treasury `petitioncost` (50).
  - **Protest / Support the Leadership**: costs 1 forest fight.
  - **Audience Chamber**: commentary section `audiencechamber`.
  - Other modules can add links via the `cityhall` hook (e.g. `towndonate`).
- **Leader's office** (pref `isleader`, set by `election`):
  - **Change Tax Rates**: tax-free allowance, low/high rates and boundary, asset seizure and threshold, rebates, a tax-exempt town and a punitively taxed town (stored in `taxation` settings and here).
  - **Make a Proclamation**: `proclaimcost` (5,000) from the treasury; the text is posted to the news and shown in the village. An empty proclamation clears it for free.
  - **Claim Expenses** (if `expensesactive`): level × 100 + dragon kills gold from the treasury, with a news line.
  - **Grant Alms** (if `almsgranting`): search a player by name; they get level × 100 gold in the bank (once per day per recipient), a news line and a mail.
  - **Wartime Powers** via the `waroffice` hook, Sebastian's advice, and **Resign** (resets the `election` settings and opens registration for a new election).
- **Server new day**: the government spends a random 100 to 10% of the treasury on a humorous item, posted to the news.

## Settings
| Setting | Description | Default |
|---|---|---|
| proclaimcost | Cost of proclamations | 5000 |
| proclaimtext | Current proclamation | (empty) |
| expensesactive | Can the leader claim expenses | 1 |
| totalcash | Cash in the treasury | 10000 |
| almsgranting | Can the leader grant alms | 1 |
| almssize | Granted alms per level | 100 |
| petitioncost | Cost of petitions | 50 |
| taxrequestcost | Cost of information requests | 500 |
| taxrequestfee | Information request fee | 550 |
| protesttotal | Forest fights spent protesting | 0 |
| hightaxtown | Town charged extra tax | (empty) |
| notaxtown | Town not charged tax | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| almsgranted | Has been granted alms today | 0 |
| expensesclaimed | Has claimed expenses | 0 |
| isleader | Is the leader | 0 |

## Hooks
- `village` – City Hall link, proclamation and protest text.
- `newday` – resets alms flag.
- `newday-runonce` – government spending.
- Provides hooks `cityhall` and `waroffice`.

## Database & files
No tables. Page code in `modules/lib/townfinance.php`. Alms are paid with a direct `UPDATE accounts SET goldinbank=...`. Reads and writes settings of `taxation` and `election`.

## Notes
- Protest and Support take a forest fight but never save `protesttotal`, so the protest/cheer messages never change.
- The new-day hook clears `expensesgranted` while the code sets `expensesclaimed`, and nothing checks either, so the leader can claim expenses repeatedly until the treasury is empty. The `almssize` setting is unused (fixed at 100 per level).
- Tax rate changes are saved straight from POST with no range checks, so the leader can enter any value.
- The treasury can go negative after the daily spending.
- `electionplaceholder` pref is checked on new day but never defined.
