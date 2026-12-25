# The Thieves Den and Upstairs

`classic-lotgd/thiefden.php` · **Category:** Inn · **Version:** 1.0 · **Author:** Sneakabout
**Requires:** None (designed to work with specialtythiefskills, drinks and breakin)
**Source:** thiefden.zip from dragonprime-reborn.ca

## Summary
Lets players prowl the Inn's upstairs corridors for random good and bad outcomes, including Cedrik's storeroom and a hidden thieves' shop run by Randall that sells combat items, a gold-boosting gem, extra PvP fights and Thief Skills training.

## Resurrection compatibility
**Not planned for conversion.** A hidden shop reached by prowling the inn's upstairs, tied to the thief specialty, and the prowling itself adds little. I removed the converted copy.

## What it does
- **Prowl the Corridors** link appears at the bottom of the Inn when the player views the upstairs room list or the "room" page after buying a room, and after a successful `breakin` force (if they have forest fights left). Prowling costs 1 forest fight and rolls 1–10:
  - 1–5: a marked door. Players with Thief Skills (`specialtythiefskills` pref `skill`) roll 5–16; if their skill is at least that they pick the lock and can enter Randall's shop.
  - 6: Cedrik's storeroom (see below).
  - 7: Cedrik's bodyguards – HP set to 1 and all gold on hand lost.
  - 8: read Seth's/Violet's diary – +2 charm.
  - 9: down a chute into dung – -2 charm.
  - 10: scavenge 10 to level×20 gold, then fight an Inn Guard (80% of the player's attack/defense/max HP; costs another forest fight). Win: 90 to level×100 gold. Lose: gold set to 0 and a link to the news.
- **Storeroom** (roll 1–12): outcomes include getting blotto (drunkenness 100 via the `drinks` module, HP doubled, strong attack buff, moved to a random forest location), a hangover version (HP halved, weak attack), stealing gold (and gems), or being thrown out by Cedrik (HP set to 2, `breakin` guilt set). A storeroom key bought from Randall improves the odds and is used up.
- **Randall's Shop**:
  - Purchase Training (Thief Skills specialists only): costs 1.0–2.0 × `traincost` × current skill in gold; raises the specialty if skill is below 8 or up to 35. Not enough gold loses the whole pouch.
  - Storeroom Key: `storelockcost` × level gold.
  - Potion of Concealment (`inviscost` gems): usable in combat, 6 rounds where the enemy cannot hit.
  - Vial of Poison (`poisoncost` gems): usable in combat, 3 rounds of attack ×2.5.
  - Gem of Truesight (`truegemcost` gems, one day): meant to give +35% creature gold.
  - Strange Powder (if `pvpdrug`): `pvpdruggoldcost` gold and `pvpdruggemcost` gems for +1 PvP fight; next new day costs forest fights equal to doses taken and gives an "Aching Limbs" buff (attack and defense ×0.8 for `pvpdrugbuff` × doses rounds).
  - Other modules can add shop links via the `thiefshop` hook.
- New day resets training count and the truesight gem. Dragon kill clears potions, poison and key if `dkclear`.

## Settings
| Setting | Description | Default |
|---|---|---|
| traintimes | How many times can you train each day | 3 |
| traincost | Cost to train per specialty level (lower limit) | 200 |
| storelockcost | Cost of the storeroom key, per level | 500 |
| inviscost | Cost of the potion of invisibility (gems) | 10 |
| poisoncost | Cost of the vial of poison (gems) | 8 |
| dkclear | Do the thief items clear on dragon kill | 1 |
| truegemcost | Cost of the Truesight Gem (gems) | 15 |
| pvpdrug | Can players buy more PvP fights here | 1 |
| pvpdruggemcost | PvP fight cost in gems | 4 |
| pvpdruggoldcost | PvP fight cost in gold | 1500 |
| pvpdrugbuff | Rounds of side effects per dose | 35 |
| pvpdrugamount | Doses allowed per day | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hastrained | Times trained today | 0 |
| invispotions | Potions of invisibility owned | 0 |
| poisonvials | Poison vials owned | 0 |
| storekey | Has a key to Cedrik's storeroom | 0 |
| truegem | Has a Truesight Gem | 0 |
| pvpdrugs | Doses of the PvP drug taken | 0 |

## Hooks
- `footer-inn` – Prowl link on the upstairs/room pages.
- `footer-runmodule` – Prowl link after `breakin` force.
- `newday` – resets, PvP drug side effects.
- `dragonkilltext` – clears items if `dkclear`.
- `fightnav-specialties` – combat links for potions and poison.
- `apply-specialties` – applies the potion/poison buffs.
- Provides the `thiefshop` hook.

## Database & files
None.

## Notes
- The Truesight Gem does nothing: the `creatureencounter` hook is handled in code but never registered at install.
- Truesight Gem purchase checks gold against the gem cost but deducts gems, so gems can go negative.
- The Strange Powder link compares against `get_module_pref("pvpdrugamount")` (no such pref, so 0) instead of the setting, so the link never appears. The purchase step also checks only gold, not gems, and the price text prints raw `%s` placeholders.
- Training allows `traintimes`+1 sessions (`<=` check).
- Losing to the Inn Guard sets gold to 0 but never marks the player dead; they are sent to the news with 0 or fewer HP.
- Training requires the Thief Skills specialty (`TS`, module `specialtythiefskills`); storeroom outcomes write prefs of the `drinks` and `breakin` modules.
