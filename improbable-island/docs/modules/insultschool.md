# Insult School

`improbable-island/modules/insultschool.php` · **Category:** Insults · **Version:** 2009-09-23 · **Author:** Dan Hall AKA CavemanJoe, ImprobableIsland.com
**Requires:** None declared (needs insults and staminasystem; optional medals)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Cuthbert's Academy of Lingual Defence in Pleasantville: players pay gems to unlock the insults module's fight options and gold to train the insult stamina actions at boosted XP. Needs insults and the Improbable Island staminasystem.

## What it does
- **Village nav** "Cuthbert's Academy of Lingual Defence" (fight section), only in the town Pleasantville (hook condition).
- **First visit**: an introduction; for 20 gems (cigarettes) the player learns insults (sets insults `able`).
- **Later visits** (only at full, 100% green stamina, otherwise Cuthbert sends them away):
  - Once Coarse + Confusing action levels total more than 20, Classy insults can be learned for 20 gems (sets insults `ableclassy`).
  - Lessons: 25 gold per lesson, with 1, 5 or 10 lesson courses for Coarse and Confusing (and Classy if learned). Each lesson performs the action once under a stamina buff giving 2.5x XP at normal stamina cost. A multi-lesson course stops early once the player drops out of full stamina.
  - Each training visit awards the medals module's `cuthbert_train` medal if medals is active.

## Settings
None.

## Player preferences
None (uses the insults module's `able` and `ableclassy` prefs).

## Hooks
- `village` – Academy nav in Pleasantville (conditional hook).

## Database & files
No tables.

## Notes
- Needs insults (word-list functions, prefs), staminasystem (`get_stamina`, `get_player_action`, `apply_stamina_buff`, `process_action`, `stamina_getdisplaycost`) and optionally medals.
- **Negative gold:** the 5- and 10-lesson courses (125 / 250 gold) are offered whenever the player has at least 25 gold, and each lesson subtracts 25 without checking, so a player can run their gold negative.
- The Classy "extended" and "full course" links lack `&iterations=`, so they give and charge for a single lesson.
- Every lesson prints the Coarse intro text regardless of type; the per-type `$traintext` and `$pretraintext` strings are mostly unused.
- The village hook calls `addnav($args['fightnav'])` without first setting its translation schema.
