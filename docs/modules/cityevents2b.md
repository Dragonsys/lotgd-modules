# City Events (Elves)

`classic-lotgd/cityevents2b.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** eph
**Requires:** None (uses the alignment module if active)
**Source:** Cities__cityevents2b.zip from dragonprime-reborn.ca

## Summary
The elven-city counterpart of City Events 1b: eight flavour events for one chosen village, with small HP, charm, gold, gem and turn effects.

## What it does
- A village special event (weight 100) that only appears when the player is in the city set in `cityevents2bloc`.
- One of eight outcomes, equal odds:
  1. A squirrel bites your thumb: −3 HP.
  2. A wizard and a faerie quarrel: flavour.
  3. A dryad appears: Elf players get "Dryad's Favour" (attack ×1.02 for 15 rounds, survives new day); others get flavour.
  4. You catch a girl's runaway rabbit: +1 charm.
  5. An illegible spell scroll, with three choices:
     - **Cast the spell anyway**: one of +1 turn, −1 gem (only if the player has more than one), or +300 gold.
     - **Try to sell it to a magician**: one of −1 charm (if at least 1) plus a news line, +1 gem, or +1 alignment.
     - **Put it in the trashcan**: nothing.
  6. Apple harvest festival: flavour.
  7. Elves fishing: flavour.
  8. The elven queen/king (Titania for female players, Oberon for male) visits: +1 forest fight and a news line about being lovesick at "Silent Whisper".
- Renaming the selected village through `changesetting` updates `cityevents2bloc`.

## Settings
| Setting | Description | Default |
|---|---|---|
| cityevents2bloc | City where the events happen | capital |

## Player preferences
None.

## Hooks
- `changesetting`: follows a rename of the selected village.
- Event hook `village`: chance 100 in the selected city, 0 elsewhere.

## Database & files
None.

## Notes
- Same "download" code at the top of the file as cityevents1b (echoes its own source when requested directly with `?op=download`).
- Outcome 1 can take the player to 0 or negative HP outside combat.
- The news line for outcome 8 hard-codes the city name "Silent Whisper".
