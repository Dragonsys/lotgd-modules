# Forest Banking Vulture

`classic-lotgd/forestbankvulture.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Catscradler
**Requires:** None
**Source:** forestbankvulture.zip from dragonprime-reborn.ca

## Summary
A secret, keyboard-only shortcut in the forest (a port of the banking vulture from LoRD): pressing "B" in the forest deposits all gold on hand into the bank. Players have to be told about it.

## Resurrection compatibility
**Not planned for conversion.** A hidden "B" shortcut banks all the gold you carry from the forest, so there is no risk in carrying it. I took out the converted copy.

## What it does
- On the forest page, if the player carries gold and the "b" hotkey is not already used by another nav, it registers an invisible hotkey "B" pointing to the module (no visible link).
- Pressing B: "an ugly vulture grabs" the gold pouch; all gold on hand is moved to `goldinbank`, logged in the debug log, and the forest page is shown again.
- No cost and no turn use.

## Settings
None.

## Player preferences
None.

## Hooks
- `forest`: registers the hidden hotkey and the allowed nav.

## Database & files
None.

## Notes
- If any forest nav uses the B hotkey, the vulture is silently unavailable.
- Gives players a way to bank gold from the forest without travelling to town, which removes some risk of losing gold (e.g. to PvP or death).
