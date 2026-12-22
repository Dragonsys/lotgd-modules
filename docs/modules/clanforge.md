# Clan Forge

`classic-lotgd/clanforge.php` · **Category:** Clan · **Version:** 1.3 · **Author:** Kalazaar
**Requires:** None
**Source:** Clans__clanforge.zip from dragonprime-reborn.ca

## Summary
Clan members can forge custom-named weapons and armour for gems, equip them or put them in a clan shop for other members to buy, and compete in forge-level Hall of Fame lists. A forest fortune-teller event changes the player's "fortune", which makes forging easier or harder. The items it creates are very strong compared with core equipment.

## What it does
- **Clan hall** (members): "Clan Forge", "Clan Shop", and clan-only weapon/armour forge HoF lists. **Hall of Fame**: server-wide "Forge Weapon HoF" and "Forge Armor HoF" (top `list` players, default 25).
- **Forging** (weapons and armour work the same way): the player types a name and pays `cost` gems (default 5) per attempt. Forging is only possible while the forge level is below 5 × dragon kills.
  - The number of failed tries needed is about level ÷ 2, reduced by fortune (capped at 500 → up to 50% fewer, max 300 tries). Each attempt before that has a 4% chance of success; once enough tries have been made, success is guaranteed.
  - Base value is level × 2 + 20. Results: "Blunt"/"Cracked" (−7, +1 level), "Bent"/"Dented" (−12, +1 level), normal (+1 level) or perfect (+5, +2 levels). Price is value × 690 gold.
  - After success the player can **Equip** it (replaces the current weapon/armour, adjusting attack/defence), **Send to Shop**, or **Discard**.
- **Clan Shop**: lists unsold items from the player's own clan with value below DKs × 3 + 1. Buying requires gold ≥ the price and DKs ≥ value × 0.33; the player pays the price minus 75% of the current item's value, and the item is equipped. The creator receives nothing.
- **Forest event** (weight 100): a hut with a fortune teller. "Take the Time" changes `fortune` by one of 0, +2, −1, +1, −2, +10 (equal odds). No daily limit.
- **Bio**: shows the player's forge weapon and armour levels.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Gems per forging attempt | 5 |
| list | How many players on the HoF | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| level | Weapon forge level | 0 |
| levela | Armour forge level | 0 |
| tries | Tries at the current weapon level | 0 |
| atries | Tries at the current armour level | 0 |
| fortune | Amount of fortune | 0 |
| name | Name of the last forged item | (empty) |
| cost | Price of the last forged item | 0 |
| value | Attack/defence value of the last forged item | 0 |

## Hooks
- `footer-clan`: forge, shop and clan HoF links for members.
- `footer-hof`: server-wide HoF links.
- `biostat`: forge levels in bios.
- Event hook `forest`: fortune-teller hut (chance 100).
- Provides hooks: `clanforge`, `clanforge-shop`.

## Database & files
- Creates table `clanshop` (shopid, type 1=weapon/2=armour, name, value, cost, clan, creator, buyer).
- Helper file `modules/clanforge/clanforge_func.php` holds all run pages. `modules/clanforge/clanforge/` is an empty archive folder.

## Notes
- **SQL injection:** the item name typed by the player (POST) is stored and then inserted into `clanshop` without escaping when sent to the shop; any clan member can inject SQL.
- **Stored HTML injection:** shop listings print item names with `output_notl(..., true)` (raw HTML), so a crafted name is rendered as HTML for every clan member browsing the shop.
- **Balance:** at forge level 0 no failed tries are required, so a player with 1 DK gets a 13–25 damage weapon or armour on the first 5-gem attempt (core equipment tops out at 15). Equipping sets the item's value to value × 690 gold, which can be sold back at the core shops for 75%, turning gems into gold.
- The equip and buy steps trust the links that lead to them, so a pending item and the shop item's clan are not checked again.
- `biostat` looks the player up by `login` from the `char` parameter, unescaped; on versions where bio links use account ids it finds nobody, and since bio pages may be reachable outside normal navigation the value should not be trusted.
- The fortune function has a duplicate `case 6`, so the "+15" result is unreachable.
- Uninstall builds a `DROP TABLE` query but never runs it, so `clanshop` stays.
