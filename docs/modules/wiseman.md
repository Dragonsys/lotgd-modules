# Wise Man

`classic-lotgd/wiseman.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** Kalazaar
**Requires:** arena 1.3
**Source:** arena.zip from dragonprime-reborn.ca

## Summary
A village event from Kalazaar's arena package: an old hermit gives a random hint about the potion-brewing ingredients and recipes used by the arena/witch garden modules.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert this hermit event.

## What it does
- Village event (chance 100). The player sees a cave on a mountainside and can **Climb up to the cave** or **Ignore it**.
- The wise man offers three topics, each giving one of four random answers (roll 1–4):
  - **Ingredients**: there are 5 ingredients and the order matters; basilisk venom is valuable; a warning about the witch's garden; or a blank stare.
  - **Potions**: notes found in the forest are two halves (English and an ancient language); the strongest potion looks weak at low levels ("Flames"); or a full recipe: Monkhood + Basilisk Venom + Monkhood + Basilisk Venom + Mandrake makes "Vires" (strength).
  - **How they work**: hints at Vires / Valde Vires, Hate (negated by Love), Navi (flying), and Flamma of Abyssus (strongest).
- Each answer ends with a link back to the village. No costs or rewards.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `village`: chance 100.

## Database & files
None.

## Notes
- The event function calls `page_header()` inside a village event (the village page has already started one) and ends with `page_footer;` without parentheses. That line is an undefined-constant statement: a notice on PHP 7, a fatal Error on PHP 8, so the event breaks the village page on PHP 8.
- With chance 100 and no daily limit, the event can appear very often.
