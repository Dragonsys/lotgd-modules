# Insults System

`improbable-island/modules/insults.php` · **Category:** Insults · **Version:** 2009-09-21 · **Author:** Dan Hall
**Requires:** None declared (needs staminasystem; taught by insultschool)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Adds "Ronsen-Kiai" fight options: the player shouts a randomly generated insult (Coarse, Confusing or Classy) at the monster, costing stamina, with a random outcome from "you get smacked in the face" to "the foe stands stunned". Needs the Improbable Island staminasystem (actions and levels); players unlock it through insultschool.

## What it does
- Players with the `able` pref (set by insultschool) see a **Ronsen-Kiai** section in fights with **Coarse**, **Confusing** and, if `ableclassy`, **Classy**, each showing its stamina cost.
- Using one runs the matching staminasystem action (which costs stamina and gains action XP) and rolls a bell curve: Coarse 20–80, Confusing 10–90, Classy 0–100, plus action level / 5. The result maps to one of seven one-round buffs:
  1. (roll <= 0) player attack and defence x0 – the foe smacks you.
  2. (<= 20) player attack/defence x0.6 (Coarse) or x0.5.
  3. (<= 40) attack x0.6/0.5, defence x1.2.
  4. (<= 60) no effect.
  5. (<= 80) foe enraged: foe attack x1.2, foe defence x0.6/0.5.
  6. (<= 100) foe demoralised: foe attack and defence x0.6/0.5.
  7. (> 100) foe stunned: foe attack and defence x0.
- Coarse is the safest (cannot roll outcome 1 or 2 at level 0); Classy has the widest spread. Higher action levels shift results upward.
- The insult text is assembled from word lists (e.g. "Piss off, wank-stain", Shakespeare-style "blithering, beef-witted clotpole").
- Level-up messages are shown when the action levels up.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| able | Player has completed Insults Class | 0 |
| ableclassy | Player can do Classy insults | 0 |
| classy | Modifier for Classy insults success | 1 |
| coarse | Modifier for Coarse insults success | 1 |
| confusing | Modifier for Confusing insults success | 1 |

## Hooks
- `fightnav-specialties` – Ronsen-Kiai links.
- `apply-specialties` – processes the insult (skill code `insult`).

## Database & files
Installs staminasystem actions "Insults - Coarse", "Insults - Confusing" and "Insults - Classy" (class Insults); removes them on uninstall. Uses core `lib/bell_rand.php`.

## Notes
- Needs staminasystem (`install_action`, `process_action`, `get_player_action`, `stamina_getdisplaycost`). insultschool sets `able`/`ableclassy`.
- The `classy`, `coarse` and `confusing` modifier prefs are declared but never read; success depends only on the stamina action level.
- `insults_run()` is empty.
