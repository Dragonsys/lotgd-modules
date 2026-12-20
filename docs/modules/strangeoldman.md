# Alter Mann im Wald

`classic-lotgd/strangeoldman.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Christian Rutsch, Christoph Meyer, Thomas Kramer
**Requires:** None
**Source:** lotgd-archivist/dragonprime_lotgd.de (2022-05-18/modules)

## Summary
A German-language version of the core "old man in the forest" event: a strange old man hits the player with a stick (charm up or down) or asks to be walked back to the village for a reward.

## Resurrection compatibility
**Not planned for conversion.** A one-screen event with one small effect and no real choice.

## What it does
Forest special event (weight 100). One of three outcomes at random:
1. He hits the player with an ugly stick: −1 charm (if the player has any charm; otherwise only a joke that the stick lost a charm point).
2. He hits the player with a pretty stick: +1 charm.
3. He is lost and asks to be taken to the village. Choices:
   - **Walk him to the village**: costs 1 forest fight; 50% +1 charm, 50% +1 gem.
   - **Leave him**: no effect (the text jokes about wolves howling nearby).

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.

## Database & files
None. Gem rewards are logged with `debuglog`.

## Notes
- A German counterpart of the English `oldman` forest event (also in this repo); there is no point enabling both.
- German text is Latin-1 encoded (umlauts), which shows garbled on a UTF-8 server.
