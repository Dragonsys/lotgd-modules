# Vigour Mortis: Drinks

`improbable-island/modules/pub_newpittsburgh_drinks.php` · **Category:** Pubs · **Version:** 2010-09-24 · **Author:** Dan Hall / Emily Hall
**Requires:** pub_newpittsburgh
**Source:** lotgd-archivist/Improbable-Island

## Summary
The drinks menu for the Vigour Mortis pub in New Pittsburgh. Three drinks give combat buffs; Zombies get a better version of one. Robots are refused service.

## What it does
- Robot players get a joke greeting from George and no drinks.
- **Brain Hemorrhage** – 35 gold. Defence ×1.12 for 15 rounds.
- **Monster Mash** – 50 gold.
  - Non-Zombies: attack ×1.2 for 25 rounds.
  - Zombies: attack ×1.2 and defence ×1.1 for 25 rounds, and +5 to the `nutrition` pref of the `staminafood` module.
- **Special Sauce** – 65 gold. Attack and defence ×1.25 for 30 rounds.
- No daily limit.

## Settings
None.

## Player preferences
None.

## Hooks
- `pub_newpittsburgh_bartender` – supplies the drink list (or the Robot text).
- `pub_newpittsburgh_drink` – charges gold and applies the buff.

## Database & files
None.

## Notes
- Writes the `nutrition` pref of Improbable Island's `staminafood` module for Zombies; harmless if that module is absent.
- Gold is taken without a second look at the balance, because the bar menu (with forced navigation) only offers drinks the player can afford.
- Stamina effects are commented out. Otherwise stock-compatible.
