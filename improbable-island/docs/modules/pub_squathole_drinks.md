# Booz: Drinks

`improbable-island/modules/pub_squathole_drinks.php` · **Category:** Pubs · **Version:** 2010-10-25 · **Author:** Dan Hall / Emily Hall
**Requires:** pub_squathole
**Source:** lotgd-archivist/Improbable-Island

## Summary
The drinks menu for Booz, the Squat Hole pub. Two cheap beers that give attack buffs. Robots get a crude joke instead of drinks.

## What it does
- Robot players get a gender-dependent joke greeting and no drinks.
- **Mudwisearse** – 5 gold. Attack ×1.05 for 8 rounds.
- **Wanker** – 25 gold. Attack ×1.3 for 25 rounds.
- A third drink ("Stinkweed", 40 gold) is commented out.
- No daily limit.

## Settings
None.

## Player preferences
None.

## Hooks
- `pub_squathole_bartender` – supplies the drink list (or the Robot text).
- `pub_squathole_drink` – charges gold and applies the buff.

## Database & files
None.

## Notes
- Gold is deducted without re-checking the balance; it relies on the bar menu (forced navigation) only offering affordable drinks.
- Stock-compatible apart from needing `pub_squathole`.
