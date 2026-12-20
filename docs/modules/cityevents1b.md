# City Events 1b (Toki)

`classic-lotgd/cityevents1b.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** eph
**Requires:** None (uses the alignment module if active)
**Source:** Cities__cityevents1b.zip from dragonprime-reborn.ca

## Summary
A set of eight flavour events for one chosen village, written for a Toki (rabbit) race city. Most are pure flavour; a few give or take small amounts of HP, charm, gold or gems.

## What it does
- A village special event (weight 100) that only appears when the player is in the city set in `cityevents1bloc`.
- One of eight outcomes, equal odds:
  1. Watching Toki children play: +3 HP.
  2. A dragon swoops over the village: flavour only.
  3. Big Clover Festival: Toki players get a "Lucky Clover" buff (defence ×1.02 for 15 rounds, survives new day); others get flavour only.
  4. A dove soils your armour: −1 charm.
  5. A lost bag, with three choices:
     - **Search for the owner**: −1 turn (if any), then one of: +1 gem, +100 gold, or +2 alignment and a news line.
     - **Loot the bag**: one of: +1 gem, or +300 gold (each −1 alignment and a news line), or the bag bites you for half your current HP (news line).
     - **Leave it**: nothing.
  6. "Smugglers" turn out to carry a carrot: news line about zero detective skills.
  7. A Toki family digging a burrow: flavour.
  8. A white Toki with a pocket watch (Alice in Wonderland reference): flavour.
- Renaming the selected village through `changesetting` updates `cityevents1bloc`.

## Settings
| Setting | Description | Default |
|---|---|---|
| cityevents1bloc | City where the events happen | capital |

## Player preferences
None.

## Hooks
- `changesetting`: follows a rename of the selected village.
- Event hook `village`: chance 100 in the selected city, 0 elsewhere.

## Database & files
None.

## Notes
- At the top of the file, `if ($_GET['op']=="download")` echoes the module's own source. Inside the game the relative path does not resolve, so it does nothing; requested directly as `modules/cityevents1b.php?op=download` it prints its own (harmless) source code.
- Outcome 4 can take charm below 0.
