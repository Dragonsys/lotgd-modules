# Die Hoehle (Waldspecial) (The Cave, forest special)

`classic-lotgd/elis_special_hoehle.php` · **Category:** Eliwoods Module · **Version:** 1.1b · **Author:** Eliwood
**Requires:** None (calls an external `give_new_loot()` function)
**Source:** elis_special_hoehle.zip from dragonprime-reborn.ca

## Summary
German forest special: the player finds a hollow in a rock, which is either a small treasure or a hidden cave with an altar of gold and rings where greed is often fatal. Parts of it are broken (gold reward never paid, ring reward calls a missing function).

## What it does
- Forest special event (weight 100). On a 1–5 roll:
  - 1, 2, 4, 5 (80%): find level×50–level×100 gold and 0–4 gems; costs 1 forest fight.
  - 3 (20%): a cave. With 2+ forest fights, spend 2 to dig in, then "enter the cave" or "leave" (leaving posts a news line that you were scared). With fewer than 2, turns drop to 0 and the event ends.
- Inside, at the altar:
  - **Take gold** – 1 in 3: "find" 100–2000 gold (news); otherwise killed by a stalactite.
  - **Take the jewelled ring** – 1 in 3: get a ring item via `give_new_loot()` (worth 1000) and a news line; otherwise killed.
  - **Take the glass ring** – 2 in 3: nothing but a news line; otherwise killed.
  - **Take everything** – always killed.
  - **Take nothing** – gain 5–10% of current experience.
- Death: lose all gold and 10% experience, HP 0, news entry, link to the Daily News.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – the encounter (chance 100).

## Database & files
None.

## Notes
- The "take gold" success only displays the amount; the gold is never added to the player.
- `give_new_loot()` is not defined in core or anywhere in this repo, so a successful jewelled-ring grab is a fatal error unless an inventory/loot module providing it is installed. That branch also does not clear `specialinc`.
- Reads `$_GET['step']` directly (undefined-index notice on first visit); forced navigation limits it to offered steps.
- `dohook` has the wrong signature, but the module registers no hooks.
