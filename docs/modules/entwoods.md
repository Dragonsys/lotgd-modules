# Ent Grove

`classic-lotgd/entwoods.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** John McNally, based on Trollbridge by Sneakabout
**Requires:** raceelf 1.0
**Source:** entwoods.zip from dragonprime-reborn.ca

## Summary
Forest special modelled on Sneakabout's Troll Bridge: the player finds a "No Trespassing" stone in an ancient grove and may cross, meeting a hostile Ent who can be talked down, tricked, fled from or fought.

## What it does
- Forest special event (weight 40).
- **Return to <village>**: you leave the forest for the village.
- **Ignore the sign**: players with `mindk` or fewer dragon kills just pass through harmlessly. Above that, the Ent appears:
  - Elves (if `likeelfs`): small talk, pass safely.
  - Trolls (if `hatetrolls`): immediate fight.
  - Everyone else chooses an excuse:
    - "I can't read!" – pass if dragon kills < 1–100 roll, else fight.
    - "I love the woods!" – pass if charm > 1–50 roll, else fight.
    - "I didn't see any sign!" – 1–5 roll (+1 for Trolls and Dwarves); 4+ means a fight, else pass.
    - "Look, a woodpecker!" – 1 in 3 escape, else fight.
    - "Run like the wind" – 2 in 7 you die (lose all gold and 10% experience, news entry); otherwise HP halved and you escape.
    - "Fight the Ent".
- **Fight**: "Arboral King of the Ents", level +2, attack 1.2× yours, defence 0.5× yours, HP 2.1× your max HP. You win when it dies or drops below a quarter of your max HP; reward is 2.5–7.5% of current experience + 100 (and you are patched up to 1 HP if needed). Losing: death, all gold and 10% experience lost, news entry.

## Settings
| Setting | Description | Default |
|---|---|---|
| likeelfs | Does the Ent like elves? | 1 |
| hatetrolls | Does the Ent attack trolls on sight? | 1 |
| mindk | DKs before a player encounters the Ent (must be exceeded) | 2 |

## Player preferences
None.

## Hooks
- Event hook `forest` – the encounter (chance 40).

## Database & files
None.

## Notes
- Race checks use the literal names `Elf`, `Troll`, `Dwarf`; only `raceelf` is declared as required.
- The Ent fight has `type` "forest", so other modules' forest battle-victory hooks fire on it.
