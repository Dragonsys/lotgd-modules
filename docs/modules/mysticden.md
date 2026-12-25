# The Mystic's Den

`classic-lotgd/mysticden.php` · **Category:** General · **Version:** 1.0 · **Author:** Sneakabout
**Requires:** None (designed around `specialtymysticpower`; also touches `darkden` and `thiefden` if active)
**Source:** mysticden.zip from dragonprime-reborn.ca

## Summary
A hidden shop for Mystical Powers users. A player who scries the forest at the gypsy learns a secret number; buying exactly that healing percentage at the healer opens a tunnel to Anyanka's shop, which sells specialty training, racial buffs, a cleansing spell and combat potions.

## Resurrection compatibility
**Not planned for conversion.** A hidden shop that only Mystical Powers players can reach, through a secret healer percentage, so it is tied to a single specialty.

## What it does
- **Gypsy**: if the player's Mystical Powers skill is above a random 3-18 and they have a skill use left, "Scry the Forest (One Skill Use)" appears. Using it costs one use and rolls 1-10:
  - 1-4: if skill >= random 5-16, a vision sets a secret number 1-10 (pref `number`) and costs 10 HP (min 1); otherwise nothing.
  - 5-6: "Shared Victory" buff (attack x1.05, 5 rounds). 7: "Shared Horror" (attack x0.95, 5 rounds). 8: -1 turn. 9: +1 turn. 10: HP set to 110% of max.
- **Healer**: when the player buys a partial heal whose percentage equals number x 10 and can afford it, an "Enter the Tunnel" link appears. Any affordable heal clears the number.
- **Anyanka's shop**:
  - Purchase Training: `traincost` x current Mystical Powers skill in gold, up to `traintimes` (+1) times a day; increments the Mystical Powers skill (see Notes). Above skill 35 the gold is taken but nothing is learned.
  - Racial Enhancement (once a day, `racebuffcost` x level gold): Dwarf HP x1.5; Elf defence x1.15 for 30 rounds; Human regen = level for 20 rounds; Troll attack x1.15 for 30 rounds; other races +1 turn.
  - Cleansing (`restoration` gems): full heal, strips all buffs, and clears curse/drug prefs of `darkden` and `thiefden`.
  - Healing Potion (`healpotioncost` x the healer's full-heal cost): usable from the fight menu, full heal.
  - Trollish Brew (`trollbrewcost` gems): in a fight sets HP to 2x max and gives attack x1.1 for 5 rounds; next new day "Aching Muscles" defence x0.9 for 25 rounds.
- Potions are kept in prefs; with `healclear` heal potions are thrown away at new day; with `dkclear` both are removed at dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| traintimes | How many times can you train each day? | 3 |
| traincost | Cost to train per specialty level | 200 |
| racebuffcost | Cost of racial buff per level | 200 |
| restoration | Cleansing cost (gems) | 5 |
| trollbrewcost | Trollish Brew cost (gems) | 10 |
| healpotioncost | Healing potion multiple of the base full-heal cost | 2 |
| dkclear | Mystic items clear on dragon kill | 1 |
| healclear | Healing potion decays on new day | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hastrained | Times trained today | 0 |
| hasbuffed | Got a racial buff today | 0 |
| trollbrew | Flasks of Trollish Brew | 0 |
| healpotion | Healing potions | 0 |
| number | Secret heal percentage (/10) to open the shop (view only) | |

Undeclared pref `badtrolleffect` flags the brew after-effect.

## Hooks
- `footer-healer`: checks the secret percentage and shows the tunnel.
- `newday`: resets daily prefs, decays heal potions, applies brew after-effect.
- `gypsy`: scry link.
- `dragonkilltext`: clears potions.
- `fightnav-specialties` / `apply-specialties`: potion use in combat.

Provides hook `mysticshop` for other modules to add shop navs.

## Database & files
None.

## Notes
- Training sets the specialty to `"MA"` before `increment_specialty()`, but `specialtymysticpower` uses `"MP"`, so training takes the gold and does not raise the skill.
- Healing Potion purchase checks gold against the base cost but charges `healpotioncost` times that, so gold can go negative.
- Shop nav checks use `>` (need more than the price) and `hastrained <= traintimes` (allows one extra training).
- The Racial Enhancement text says you hand over gems; gold is charged.
- Training cost is 0 with skill 0.
