# Elessas Waterfall

`classic-lotgd/elessasfall.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Elessa, technical assistant: Oliver Brendel
**Requires:** None
**Source:** elessasfall.zip from dragonprime-reborn.ca

## Summary
A gender-sensitive forest special where the player comes across an elven maiden bathing at a waterfall and can watch, talk to her (male characters) or provoke her (female characters). Outcomes depend on charm and race and range from charm and buffs to losing all gold or having your weapon destroyed. Content is mildly suggestive (peeping theme).

## What it does
- Forest special (weight 100). Elves, Trolls and Dwarves get race-specific flavour text. Race modifiers below use the exact race names `Elf` (+2), `Troll` (-2), `Dwarf` (-1).
- **Walk away**: nothing. **Investigate** leads to the waterfall with these options:
- **Gaze**: roll 1–5 plus race modifier (clamped 1–5): 1 = +1 charm (males also +20% current HP); 2–3 = nothing; 4 = "Elvish Haunting Charm" debuff (30 rounds, x0.8 attack/defence); 5 = lose all gold and 1 charm (or 2 charm if no gold).
- **Talk** (males) / **Provoke** (females): score = round(charm × 10 / (2 × `maxcharm`)) plus race modifier, clamped 1–5 (so with default 100, charm 100 is needed for a 5 before modifiers).
  - Talk: 5 = +3 charm and a 40-round "Elven Maiden" regen buff (regen = level), news entry; 3–4 = nothing; 2 = 20-round x0.5 attack/defence debuff; 1 = a large elf destroys your weapon (becomes "Metal parts", 0 damage), or if unarmed your armour ("Rags"), or else -1 max HP; HP set to 1; news entry.
  - Provoke: 5 = +1 charm; 3–4 = nothing; 2 = 30-round x0.7 attack/defence debuff; 1 = lose all gold and 1 gem (or all gold and 1 charm, or 2 charm if broke), news entry.
- **Run away**: 50% chance to trip for 1 to maxHP/5 damage; if that would kill you, you are revived at 1 HP with +1 charm and -1 forest fight.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxcharm | PC charm value for the best result | 100 |

## Player preferences
None.

## Hooks
- Event hook `forest` – the encounter (chance 100).

## Database & files
None.

## Notes
- Elven Maiden buff has a typo `"defmod">=1.2` (comparison instead of `=>`), so it gives no defence bonus.
- `if ($losthp=1)` is an assignment, so "You lose one permanent hitpoint" is always printed in the worst Talk outcome, even when the weapon or armour was destroyed instead.
- The weapon/armour destruction is permanent and quite harsh for a random event.
