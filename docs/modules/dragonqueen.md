# Dragon Queen

`classic-lotgd/dragonqueen.php` · **Category:** Forest Specials · **Version:** 1.31 · **Author:** Kalazaar
**Requires:** None
**Source:** dragonqueen00.zip from dragonprime-reborn.ca

## Summary
A multi-step forest event in which the player explores a cavern looking for the Dragon Queen. Outcomes range from gems, forest fights and permanent hitpoints to death, lost favor, a free new day or a fight with the Dragon King.

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** The "gift of a New Day" outcome cannot give a second new day. Details: Sets lasthit to force a new day; resurrection_newday_eligible() uses the lastnewday marker (lib/newday_daily.php:126-131), so the gift does nothing. Rest of the event (gems, fights, Dragon King fight) is fine. (Core file paths are in the Resurrection v1.1.0 source.)

## What it does
- Forest special event (chance 100). The player finds an ivy-covered cave and can enter it (nothing happens), run (nothing happens) or back away, which drops them into a cavern.
- In the cavern: "Close your eyes" costs 4 forest fights (not below 0) and ends the event. "Continue" shows five tunnels; each pick rolls 1–5:
  1. Cave-in, back to the tunnel choice.
  2. Exit to the forest with +2 gems.
  3. Death: alive set false, hitpoints 0, 10% experience lost, all gold lost, news entry.
  4. Waterfall: +1 to `maxhp` (default 3) maximum hitpoints, tracked in the `extrahps` pref.
  5. A trapped fairy. Freeing her rolls 1–3: carried further in (fork of tunnels), lose 1 forest fight and back to the cavern, or +2 forest fights and go on. Walking past gives +1 gem.
- Further on, an underground stream: swim (scare, back to the choice), take the path to a troll who guides you out for 2 gems (or refuse and lose 1 forest fight), or take a boat to a three-way fork.
- At the fork (rolls 1–3): the Dragon Queen grants a new day (resets `lasthit`, shows `images/dq_gold.gif`); or the player cracks eggs and loses `favor`% (default 50) of their favor; or the Dragon King attacks (`images/dq_black.gif`).
- The Dragon King fight runs through `runmodule.php?module=dragonqueen&op=attack`: level +2, attack and defense = player's +1, health = 1.76 × max hitpoints. Victory gives level × 18–26 + 4 × dragon kills experience and, if `witchgarden` is active, a dragon scale in that module's `scale` pref. Defeat kills the player, takes all gold and 10% experience.
- Install: copy `modules/dragonqueen/dq_gold.gif` and `dq_black.gif` to the game's `images/` folder.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxhp | How many hitpoints can the Dragon Queen give (1–5) | 3 |
| carrydk | Do max hitpoints gained carry across DKs? | Yes |
| favor | Percentage of favor lost | 50 |

## Player preferences
None declared. The code uses an undeclared `extrahps` pref to store hitpoints gained.

## Hooks
- `hprecalc` – removes the gained hitpoints from the DK hitpoint total; if `carrydk` is off, also drops them and clears `extrahps`.
- Event hook `forest` – chance 100.

## Database & files
No tables. Images in `modules/dragonqueen/` (must be copied to `images/`). The image captions link to arcanetinmen.dk.

## Notes
- The paying troll path takes 2 gems without checking the player has them (gems can go negative); several forest-fight losses can also push turns below 0.
- After the fork result the code always adds "Return to Forest" and clears `specialinc`, so the player can simply walk away from the Dragon King.
- The Dragon King victory text says "return to the forest" but the module does not restore the player's hitpoints or handle `restorepage`; the new-day result sets `restorepage` to forest.php.
