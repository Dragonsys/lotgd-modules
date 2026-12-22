# Der Richtplatz

`classic-lotgd/richtplatz.php` · **Category:** Stadttor · **Version:** 1.0 · **Author:** Apollon und BansheeElhayn
**Requires:** stadttor 1.7
**Source:** stadttor-pack.zip from dragonprime-reborn.ca

## Summary
German-language add-on for the Stadttor (city gate) pack: an execution ground outside the gate with a chat area and two random-outcome searches, one of which can kill the player.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one. It is an add-on for the Stadttor pack, which is not planned either.

## What it does
- The city gate gets a "Zum Richtplatz" (to the execution ground) link and a line in its description.
- The square has a description, a commentary area (`richtplatz`) and two actions. A forest link is shown except in the capital and the ghosttown/icetown villages.
- **Platz untersuchen** (search the square), free, one of six:
  - poster or parchment advertising (nothing);
  - twist your ankle (hitpoints x 0.95);
  - a beggar: with 10+ gold you give 10 gold and gain 1 charm, otherwise lose 1 charm;
  - waste time: lose 1 forest fight, or if none left hitpoints x 0.98;
  - glitter by the scaffold: 3 gems, 250 gold, or a worthless shard (2 in 4).
- **Halde untersuchen** (search the refuse heap) costs 1 forest fight (without turns you just lose 1% hitpoints). One of 15:
  - lose or gain 1 charm (the old man's stick), 1 gem, 1 gold, 100 gold, 3 gems plus hitpoints set to 1, a rat bite (hitpoints x 0.98), several joke finds with no effect;
  - a potion with seven outcomes: +/-1 max hitpoint, hitpoints x 1.2 or x 0.8, hitpoints x 1.2 and +3 turns, hitpoints x 0.8 and -3 turns, or death;
  - falling onto a stump: death.
- Death here sets the player dead with 0 gold and adds a news line.

## Settings
None.

## Player preferences
None.

## Hooks
- `stadttor`: link from the city gate.
- `stadttor_beschreibung`: description line.

Provides hooks `richtplatz_beschreibung` and `richtplatz` for other modules.

## Database & files
No tables. Commentary section `richtplatz`.

## Notes
- Text is German only.
- Heap result 4 (gem) has no `break`, so it also prints the cat-skeleton text.
- On death, `experience*0.95` is a statement without assignment, so no experience is lost; the dead player still gets the normal return links on the same page.
- The -3 turns potion can take turns below zero.
