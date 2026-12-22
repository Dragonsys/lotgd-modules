# Pilze, Kräuter und Beeren

`classic-lotgd/pilze.php` · **Category:** Fertigkeiten - Wald · **Version:** 1.0 · **Author:** Michael Jandke
**Requires:** fertigkeiten 1.0 (the Küchenhaus part also needs wettkampf / Platz der Voelker)
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
German skill-based forest event: players find mushrooms, herbs or berries, try to identify them with their cooking/herbalism skill, and either eat them in battle for buffs (or poison) or sell them to the lizard Phsela in the Küchenhaus on the Platz der Voelker. Text is German only.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the mushroom event.

## What it does
- **Forest event** (chance 100): a random plant type (mushroom, herb, berry) of a random hidden category (good, neutral, poisonous). Options:
  - **Identify** with the cooking skill (`kochen`), modified by specialty code (MO -10, TS -5, WA +5, DR +10). Roll below -30: random guess; -30 to +10: unsure (good and poisonous can be confused, neutral may look good); +10 or more: correct. Then keep or throw away.
  - **Pack it unidentified** (for later identification).
  - Leave it.
- **Using plants in battle**: identified plants appear as "Items" in the fight navs. The real category (not the guessed one) decides the effect, lasting 5-10 rounds:
  - Mushroom: attack/defense x1.1 / nothing / poison (5-10% of max HP damage per round).
  - Herb: regeneration of max HP / rounds per round / nothing / poison.
  - Berry: attack x1.2 / nothing / attack x0.7 and defense x0.8.
- **Küchenhaus** (nav on the Platz der Voelker): Phsela identifies plants correctly for level x 100 gold and buys identified plants: good 75 x level, neutral 50 x level, poisonous 0. If the player's identification was wrong he pays by the true category (and may underpay without saying so). Ordering food and private dinners are "not yet implemented".
- **Healer**: while poisoned, the healer offers a cure for level x 50 gold that removes the poison buffs and heals half the missing HP.
- A dragon kill empties the plant inventory.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| alleitems | All plants the player carries (serialized, view only) | empty array |

Undeclared pref `item` holds the plant currently being handled.

## Hooks
- `potion`: "Vergiftung heilen" (cure poison) at the healer.
- `pdvnavsonstiges`: Küchenhaus nav on the Platz der Voelker.
- `dragonkill`: clears inventory.
- `fightnav-specialties` / `apply-specialties`: lists and uses plants in combat.
- Event hook `forest` (chance 100).

## Database & files
No tables. Helpers in `modules/pilze/` (`pilze_lib.php` has the buffs and the German plant names). Needs `lib/fert.php` (shipped as `modules/fertigkeiten/lib/fert.php`).

## Notes
- The plant is chosen in combat by the `key` URL value; any other module that uses a `key` parameter on fight links would also consume a plant.
- Inventory size is unlimited.
- The identify and sell steps do not check gold or the item again, and depend on the core's navigation checks.
