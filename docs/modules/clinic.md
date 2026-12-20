# Apothecary/Clinic

`classic-lotgd/clinic.php` · **Category:** Village · **Version:** 0.8 · **Author:** ShadowRaven
**Requires:** None
**Source:** Clinic.zip from dragonprime-reborn.ca

## Summary
Players can catch poison ivy in the forest (a small permanent attack/defense penalty) and get it cured at a village apothecary, either directly for a fee or by collecting three herbal ingredients found while fighting in the forest.

## What it does
- **Catching it**: after any battle win, a player who is not already sick has a `random`% chance (default 5) to get "Poison Ivy": attack and defense x0.98, lasts until cured, survives new days. It is meant to wear off after `days` game days (default 5), but see Notes.
- **Ingredients**: if `cure` is on, each battle win has a `chance`% (default 12) to find an ingredient (one of 16 herbs such as Mandrake root, Lavender or Bat guano). They go into a pouch, viewable from a "Pouch" link in the character stats (pref `user_showpouch`).
- **The apothecary** (gate nav of the village set in `aploc`, named by `clinicname`): a sick player can "Go Through the curtain" for a fee: `gold` gold (cost type Gold), `gems` gems (Gems), or both.
  - With `cure` off, they are cured on the spot.
  - With `cure` on, they are told three random ingredients to bring; ones already in the pouch count immediately. Once all three are found, "Give your Ingredients" then "Drink Elixir" cures them and uses up one of each.
- The cure also recognises other ailment names (Poison Oak, Pneumonia, Food Poisoning, Small Pox, etc.) set in the `what` pref, presumably by companion modules; this module only creates Poison Ivy.
- Dragon kill re-applies the buff if the player is still sick.

## Settings
| Setting | Description | Default |
|---|---|---|
| clinicname | What is the clinic called? | Apothecary |
| aploc | Where does this appear | main village |
| cost | Currency to use (Gold, Gems, Both) | Gold (0) |
| gold | Gold cost of a visit ("per level" in the label, but charged flat) | 5 |
| gems | Gem cost of a visit | 2 |
| cure | Make users find ingredients for cure? | 1 |
| chance | % chance of finding ingredients in the forest | 12 |
| random | % chance of getting poison ivy in the forest | 5 |
| days | Days poison ivy lasts if not cured | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| sick | Does this user have an infliction? | 0 |
| what | What infliction | empty |
| user_showpouch | Show pouch in character info? | 1 |
| have | Has any ingredients | 0 |
| amount1–amount16 | Count of each ingredient | empty |
| target1–target3 | Ingredients needed | empty |
| got | How many needed ingredients found | empty |
| daysleft | Days left till automatically cured | empty |

## Hooks
- `battle-victory`: poison ivy chance and ingredient finds (any battle type, not only forest).
- `charstats`: pouch link.
- `village`: apothecary nav.
- `newday`: counts down `daysleft` and clears sickness at 0.
- `dragonkill`: re-applies the buff.
- `changesetting`: meant to follow a village rename.

## Database & files
None. Run code in `modules/clinic/clinic.php` (duplicate copy in `modules/clinic/clinic/`).

## Notes
- The new-day auto-cure strips buff `poison oak` instead of `poisonivy`, so the penalty stays even after the module marks the player healthy; only the clinic removes it.
- The fee check requires both enough gold and enough gems regardless of the chosen currency.
- The forest copy of "Arrowleaf clover " has a trailing space, so finding it never counts toward a target. Anise seeds are counted without the cap of 3; if `got` passes 3 the "Give" option never appears and the player cannot finish the cure.
- `changesetting` updates a setting named `hutloc` instead of `aploc`, so renaming the village loses the clinic.
- The ingredient check in `op=check` has an `a || b || c && got<3` precedence slip; harmless in practice.
