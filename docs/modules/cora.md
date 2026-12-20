# Cora im Wald (Cora in the Forest)

`classic-lotgd/cora.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Nightborn
**Requires:** None
**Source:** cora_german.zip from dragonprime-reborn.ca

## Summary
A German-language joke forest event: the player finds Cora (a ranting woman, name configurable) stuck in a tree and can help her, taunt her, fight her or walk away. All text is in German.

## What it does
- **Forest event** (weight 100) with four choices:
- **Climb the tree with earmuffs** (one of six results):
  - Fall: lose up to half your hit points (skipped if it would kill you).
  - Get "spammed": a 30-round debuff (attack and defense x0.8) and a news line.
  - Rescue her and listen to her thanks: lose up to half your remaining turns.
  - Fall into thorns: lose 1–3 charm.
  - Find her purse: gain 1 to (turns + level) x 50 gold, plus the charm result below (see Notes).
  - Laugh: gain 1–3 charm.
- **Quote admin sayings at her** (one of three results): +1 charm; lose `loss` percent of experience; or a 30-round buff (attack and defense x1.2).
- **Walk away** (one of three results): +1 turn; +1–100 gold; or lose up to a third of your hit points (skipped if it would kill you).
- **Fight her**: a creature one level above the player, with attack of level + dragon kills + 1 and hit points up to the player's maximum. Called "kleine Cora" below level 5 and "gewaltige Cora" above level 9. Winning gives `fightexp` percent experience and a news line. Losing costs `fightexp` percent experience and all gold, with a news line and a link to the Shades. Developers get an extra "flee to village" nav.

## Settings
| Setting | Description | Default |
|---|---|---|
| loss | Experience lost (percent) from the bad taunt result | 5 |
| fightexp | Experience gained or lost (percent) from the fight | 8 |
| coraname | Cora's name (colour codes allowed; should be female for the text) | Cora |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- The file is saved in Latin-1 (umlauts), which will show as broken characters on a UTF-8 server unless converted. Translate the text for English sites.
- The "purse" result is missing a `break`, so it also gives the charm result.
- On defeat the module does not set the player dead (`alive`) or adjust hit points itself; it only links to the Shades.
- The victory message about experience gained never shows (it checks a variable before setting it).
- Buff names embed the setting value directly and are not translation-ready (noted in the code).
