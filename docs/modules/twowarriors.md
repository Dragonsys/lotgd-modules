# Adventures of 2 Warriors

`classic-lotgd/twowarriors.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Kyle Spence (Ignatus)
**Requires:** None
**Source:** twowarriors.zip from dragonprime-reborn.ca

## Summary
A joke forest event about two named warriors (by default the author's friends Lykidy and Nightsflame). The player explores a tree house, reads chapters of a book about them, or carves into a wooden chicken (a commentary area). Most of the intended rewards and penalties do not work.

## What it does
- Forest event, chance 60. The player can climb into a tree house or leave.
- Inside: read the book or go to the **Wooden Chicken**, which shows a commentary section (`chickenscratch`) where players can post.
- Book chapters, each with a random 1-in-3 outcome where noted:
  - **Juice Making**: lose `hitpointslost` % of HP, get a "grew hair on chest" news line, or get fully healed.
  - **The Fire Days**: gain gold, lose `charmlost` charm, or nothing.
  - **Acronyms**: lose HP plus a news line, gain `gemsgained` gems, or nothing.
  - **Farmie beating**: lose charm, gain gold, or nothing.
  - **Tim Hortons?** and **Knights Order of the Black Rose**: flavour text only.
- **Leave** ends the event.

## Settings
| Setting | Description | Default |
|---|---|---|
| warrior1 | Who is the first warrior | Lykidy |
| warrior2 | Who is the second warrior | Nightsflame |
| hitpointslost | Percentage of hitpoints lost | 30 |
| charmlost | How much charm is lost | 2 |
| gemsgained | Number of gems found | 1 |
| goldgained | Amount of gold found | 50 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 60).

## Database & files
Uses the core commentary table (section `chickenscratch`).

## Notes
- The code reads `hitpointslost`, `charmlost` and `gemsgained` with `get_module_pref` instead of `get_module_setting`, and uses an undefined `$goldgained`. As a result HP loss, charm loss, gem and gold rewards are all 0. Only the full heal and the news lines have any effect.
- The text includes real-world references (Tim Hortons) and in-jokes that admins may want to rewrite.
