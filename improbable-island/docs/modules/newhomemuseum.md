# Newhome Museum

`improbable-island/modules/newhomemuseum.php` · **Category:** Improbable · **Version:** 2008-12-03 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A flavour-text museum in the NewHome village that tells Improbable Island backstory through exhibits. It has no game effect beyond counting how many exhibits a player has read. It is written for the Improbable Island setting but uses only stock functions.

## What it does
- When the player is in the village whose location is exactly `NewHome`, a "NewHome Museum" link is added under the village's fight nav section.
- The lobby offers four halls, each with exhibits that show a page of lore text:
  - **Main Hall** – six diary entries (left side, chained with "next entry" links) and three memos/letters (right side).
  - **Hall of Diversity** – eight mannequins, one per Improbable Island race (human, zombie, kittymorph, midget, mutant, robot, gobot, joker).
  - **Hall of Relics** – a computer and "the Google".
  - **Hall of Revolutions** – one exhibit, an EMP-proof computer.
- The first time a player views each exhibit, a per-exhibit "seen" pref is set and `exhibitsseen` is incremented (20 exhibits in total). Nothing in the module uses the count; it is only shown with `debug()` in the lobby.
- No costs, turns or rewards. "Leave the Museum" returns to `village.php`.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| exhibitsseen | How many exhibits the player has looked at | 0 |
| seendiary1 … seendiary6 | Has the player seen diary entry 1–6 | 0 |
| seenmemo1 … seenmemo3 | Has the player seen memo 1–3 | 0 |
| seenrace1 … seenrace8 | Has the player seen race mannequin 1–8 | 0 |
| seenrelic1, seenrelic2 | Has the player seen relic 1–2 | 0 |
| seenrevo1 | Has the player seen the Revolution exhibit | 0 |

## Hooks
- `village` – adds the museum link when the player's location is `NewHome`.

## Database & files
No tables. Single file.

## Notes
- Raises its own hook `newhomemuseum` on the lobby page, so other modules can add text or navs there.
- Needs a village/city named `NewHome` (the Improbable Island starting town); on a stock server it would run but the link only appears if such a location exists. Changing the location string is the only edit needed to use it elsewhere; the lore is Improbable Island-specific.
- `exhibitsseen` is collected but not used anywhere in this module (presumably meant for a medal or reward elsewhere).
- Comments list planned exhibits (e.g. a Trick-Or-Treat Kid relic) that were never written.
- `lib/villagenav.php` is included but `villagenav()` is not used; the exit link is hard-coded to `village.php`.
