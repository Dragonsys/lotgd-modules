# Chipmunks

`classic-lotgd/chipmunks.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A one-screen joke event in which a chipmunk steals a small amount of gold from the player. The closing text ("Lirpa Loof", April Fool backwards) suggests it was meant to be switched on for April 1st.

## Resurrection compatibility
**Not planned for conversion.** The event fits on one screen, has one small effect and gives the player no real choice.

## What it does
- Random event in the forest and in the village (event weight 100 each, no conditions).
- If the player carries gold, a chipmunk takes `min(rand(94–104), rand(1–gold on hand))` gold, so at most 104 gold. The amount is added to the player's `goldstolen` pref.
- With no gold on hand the chipmunk runs off with nothing.
- No choices; the event ends immediately.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| goldstolen | Total gold the chipmunks have taken from this player | 0 |

## Hooks
- Event hook `forest` – chance 100.
- Event hook `village` – chance 100.

## Database & files
None.

## Notes
- The `continue` op (the "Lirpa Loof!" page) is dead code: its nav is commented out.
- Weight 100 in both places is high compared with most events; disable it after the joke day.
