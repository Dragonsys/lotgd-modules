# Well of Enutorf

`classic-lotgd/wellenutorf.php` · **Category:** Forest Specials · **Version:** 1.31 · **Author:** Enhas
**Requires:** None (optional `salesman` integration)
**Source:** wellenutorf.zip from dragonprime-reborn.ca

## Summary
A forest special where the player finds a golden wishing well and can throw in 1, 2 or 3 gems (or the salesman's rare gold coin) for a random good or bad result. More gems give better odds; the best results include equipment upgrades and Hunter's Lodge points.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [The Wishing Fountain](fountain.md) (`fountain`), replaces it, together with [Wishingwell](wishingwell.md): a new module for Resurrection Enhanced with the same idea, in [enhanced/fountain/](../../enhanced/fountain/README.md).

## What it does
Forest event (weight 100). Choices: Throw 1/2/3 Gems, Throw Rare Coin (only if the player bought the coin from the `salesman` module), or Leave. Without enough gems the player just walks away. The gems are always spent. Results by roll:

- **1 gem** (roll 1–14): 1–2 nothing, lose a turn; 3–4 +1 forest fight; 9–14 a gas spirit: 1 in 4 the player dies (all gold lost, -5% experience), otherwise a "Happiness Vibes" buff (attack +5–15% for 10–15 rounds); 5–8 nothing happens.
- **2 gems** (roll 15–32): 15 lose a turn; 16/20/22 +1 charm; 17/23 -1 charm; 18/21/24 gold = level x 50–135; 19/25 bee sting, -10% hitpoints; 29–32 a cursed ring: 3 in 5 +2–4 charm, 1 in 5 lose a turn and 90% of current hitpoints, 1 in 5 death (all gold lost, -10% experience); 26–28 nothing.
- **3 gems** (roll 33–50, or 33–49 if donor rewards are off): 33 lose a turn; 34/38/46 +3 forest fights; 35/47 -2 forest fights; 36/39 +10% experience (min 50); 37 -5% experience (if at least 25); 40–41 4–6 gems back; 42 one gem back; 43–44 "Golden Dust" buff (attack and defense +15–25% for 15–25 rounds); 45 "Dark Dust" debuff (attack and defense -10–20% for 15–20 rounds); 50 gain `donorpoints` Lodge points; 48–49 nothing.
- **Rare coin** (roll 51–55, or 51–53 if donor rewards are off): 51–52 weapon and armour get "+1" (damage/defense +1, value x1.33), or 200–300 gold per level plus 2–3 gems if the gear already has a +1/-1 suffix; 53 the coin is thrown back (kept); 54–55 gain `donorpoints2` Lodge points.

## Settings
| Setting | Description | Default |
|---|---|---|
| buff1 | Happiness Vibes buff survives new day | 0 |
| buff2 | Golden Dust buff survives new day | 1 |
| buff3 | Dark Dust buff survives new day | 1 |
| donorpoints | Lodge points from throwing gems (5–100) | 25 |
| donorpoints2 | Lodge points from throwing the rare coin (5–300) | 100 |
| donorenabled | Can donor points be earned from this event | 1 |

## Player preferences
None. Reads and clears the `salesman` module's `hascoin` pref.

## Hooks
- Event hook `forest`: chance 100.

## Database & files
None. Lodge points are added directly to `accounts.donation`.

## Notes
- Awarding real `donation` points makes Lodge purchases available without payment; disable `donorenabled` if Lodge points are tied to real donations.
- The equipment upgrade only checks for an existing " +1"/" -1" suffix, so gear upgraded by other modules with different suffixes can be upgraded again.
