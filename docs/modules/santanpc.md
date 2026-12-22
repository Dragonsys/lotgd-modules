# NPC Characters - Santa

`classic-lotgd/santanpc.php` · **Category:** NPCs · **Version:** 1.1 · **Author:** WebPixie, template by Lonny Luberts
**Requires:** None
**Source:** santanpc98.zip from dragonprime-reborn.ca

## Summary
Creates a "Santa Clause" NPC account that always appears online in one village and randomly posts Christmas comments, gossip about players and news lines into the village chat.

## Resurrection compatibility
**Not planned for conversion.** Santa and his Christmas chatter are seasonal content, and I decided not to offer holiday or seasonal modules on Resurrection Enhanced.

## What it does
- **Install:** asks the admin for a password, then creates an account `santanpc` (level 15, 1000 attack/defense/HP, "Jolly Ol'e Santa Clause") and stores its id in `npcid`. Uninstall deletes the account.
- **On every village page:** keeps Santa's account marked as logged in and alive in `npcloc` (laston 5 minutes in the future), heals him and deletes his mail. With odds 20 in `howmuch`, when the viewer is in `npcloc`, Santa posts one of ~50 lines into the village commentary, e.g. the custom comments, remarks about the viewer, a random player's charm, job (jobs module) or naughty/nice (lonnycastle), or adds a news line.

## Settings
| Setting | Description | Default |
|---|---|---|
| npcloc | Where Santa hangs out | capital |
| howmuch | How much Santa says (1500 a lot … 3000 seldom) | (none) |
| comment1–3 | Custom comments | Christmas lines |
| npcid | NPC account id | |

## Player preferences
None.

## Hooks
- `village`: account upkeep and random posting.

## Database & files
Creates and deletes an `accounts` row; writes `commentary`, deletes Santa's `mail`, reads `module_userprefs` of lonnycastle/jobs.

## Notes
- `howmuch` has no default; until it is saved, `e_rand(1, 0)` is always under 21 and Santa posts on every village page view.
- Every village page view runs several queries, including an UPDATE of the NPC account.
- **PHP 8:** `$rowz[sex]` and `$session[user][sex]` use bare constants; those lines are fatal errors on PHP 8.
- Player names and weapon names are inserted into the commentary SQL inside double quotes without escaping; a name or weapon containing `"` breaks or alters the query.
- The NPC has 1000 attack/defense and is always "online" and alive, so it may appear in PvP and online lists.
