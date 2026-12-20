# Lu-Tze, History Monk

`classic-lotgd/lutze.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Kai Borschinsky
**Requires:** None
**Source:** lutze_en.zip from dragonprime-reborn.ca

## Summary
A forest and travel random event based on Lu-Tze from Terry Pratchett's Discworld. The monk takes forest fights or experience from some players, stores them in a shared pool, and hands them out to other players later.

## What it does
- Appears as a forest event (weight 100) and a travel event (weight 20). There is no daily limit and no player choice; the outcome is rolled immediately.
- A roll of 0–4 picks the outcome:
  - **0–1 (turns):** If the player has more than 10 turns and `e_rand(0, max(dragonkills, 50)) > 25`, the monk takes 1 to turns/10 (at least 2) turns and adds them to the shared `FFFonds` pool. Otherwise, if the pool is not empty, the player gets 1–5 turns from it (never more than the pool holds). If neither applies, he recites "Rule 2" and nothing happens.
  - **2–3 (experience):** If the player has more than 1000 experience and `e_rand(0,50) > 20` (about 59%), he takes 100 to experience/10 (at least 200) experience into the `XPFonds` pool. Otherwise, if the pool holds more than 100, he gives 100 to min(pool, experience/10 (at least 200)) experience. Otherwise he recites "Rule 3".
  - **4:** He recites "Rule 1" and nothing happens.
- Every take or give is announced in the daily news as an "urgent time adjustment".

## Settings
| Setting | Description | Default |
|---|---|---|
| XPFonds | Number of experience points stored in the pool | 0 |
| FFFonds | Number of forest fights stored in the pool | 0 |

These are running totals the module changes itself; they are not meant to be tuned.

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.
- Event hook `travel` – chance 20.

## Database & files
None beyond the two module settings.

## Notes
- Function names are written `LuTze_...`; PHP function names are case-insensitive so this works with the `lutze` module name.
- `runevent` calls `page_header("Lu-Tze")` itself, which is unusual for an event and may change the page title of the forest/travel page.
- The player's name is passed through `translate_inline` before going into the news, which is harmless but pointless.
- Because the event has weight 100 in the forest and no once-per-day limit, it can fire often; high-level players with many turns and experience lose most often.
