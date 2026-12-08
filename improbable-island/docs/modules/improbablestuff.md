# Improbable Stuff

`improbable-island/modules/improbablestuff.php` · **Category:** General · **Version:** 2008-08-29 · **Author:** Dan Hall
**Requires:** None declared (uses staminasystem, staminafood, smoking, worldmapen)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Improbable Island's early consumable-item system: counts of 13 item types (medkits, grenades, teleporters, ration packs and so on) are kept as module prefs and used from the village, jungle (forest), world map, fights and the graveyard. This module only handles using items; they are sold or given by other modules (e.g. improbablestufftrading/gifting). It predates the later iitems system. Several items call II modules (staminasystem, staminafood, smoking, worldmapen), so on a stock server only the medkits, grenades, teleporter and kitten card would work.

## What it does
"Use Equipment" navs appear in the village, forest and world map for items the player holds:
- **Small / Large Medkit** – +20 / +60 HP, capped at max HP.
- **Energy Drink** – +25,000 stamina and +5 staminafood nutrition.
- **Nicotine Gum** – resets the `smoking` module's craving timer and applies its `smoking` buff.
- **Power Pill** – +250,000 stamina and a 10-round regeneration buff (max HP / 10 + 1 per round).
- **Ration Pack** (not for Robot, Gobot, Foebot, Joker, Stranger races; only if staminafood fullness < 100) – +40 fullness, +30 nutrition, +10 fat, +100,000 stamina.
- **Monster Repellant Spray** – lowers the worldmapen encounter chance by 25 points for the day and applies a buff lowering monster attack/defence.
- **One-Shot Teleporter** – pick any valid village (core `villagename` plus the `validlocation` hook) and be moved there; clears `specialinc`.

In fights (`fightnav-specialties`):
- **BANG Grenade** – one hit of 5+attack to 10+2x attack.
- **WHOOMPH Grenade** – burn damage every round until the fight ends.
- **ZAP Grenade** – foe attack and defence set to 0 for 2–7 rounds.
- **Power Pill**, **Repellant Spray** (attack/defence x0.5 for 10 rounds), **One-Shot Teleporter** (leaves the fight).
- **Improbability Bomb** – random 1–9: ~900–1100 gold; +1 gem; big hit; instant kill (1,000,000+ damage); forced teleport; +2 charm; 4 rounds of sparks hitting both sides; a Purple Monster companion for the fight; or 100–500 damage to the player.

In the graveyard (`ramiusfavors`): **Kitten Card** gives +30 favour with The Watcher (Ramius).

New day resets the spray effect and worldmapen encounter chance; dragon kill empties all item counts.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| item1number | Small Medkits held | 0 |
| item2number | Large Medkits held | 0 |
| item3number | Energy Drinks held | 0 |
| item4number | Nicotine Gum held | 0 |
| item5number | Power Pills held | 0 |
| item6number | One-Shot Teleporters held | 0 |
| item7number | BANG Grenades held | 0 |
| item8number | WHOOMPH Grenades held | 0 |
| item9number | ZAP Grenades held | 0 |
| item10number | Monster Repellant Sprays held | 0 |
| item11number | Ration Packs held | 0 |
| item12number | Improbability Bombs held | 0 |
| item13number | Kitten Cards held | 0 |
| repellantbuff | Monster attack % used by the repellant spray buff | 100 |

## Hooks
- `forest`, `village`, `worldnav` – Use Equipment navs (village also strips Improbability Bomb buffs).
- `fightnav-specialties` / `apply-specialties` – combat items (uses skill code `improbablestuff`).
- `ramiusfavors` – Kitten Card.
- `newday` – resets `traveladd`, worldmapen `encounterchance` and `repellantbuff`.
- `dragonkill` – clears all items.
- `count-travels` – registered but not handled.

## Database & files
No tables.

## Notes
- Relies on staminasystem (`addstamina`), staminafood prefs, the `smoking` module and worldmapen (`encounterchance`, `worldmapen&op=continue`).
- **PHP 8:** the medkit messages use `$session[user][hitpoints]` (bare-word keys), which is a fatal error on PHP 8.
- Repellant spray stores the buff value as a fraction (0.9) in `repellantbuff`, but the next use subtracts 10 from it again, so a second spray in a day gives a negative attack/defence multiplier.
- The teleporter count is reduced when the destination list is shown, and the fight nav for it simply leaves the battle, so it doubles as a guaranteed escape.
- The village list is built from the `validlocation` hook as in stock travel; destination names are passed through the URL with `htmlentities`.
- `traveladd` is read and reset but never declared or used.
