# NPC Characters - Ramius

`classic-lotgd/ramiusnpc.php` · **Category:** NPCs · **Version:** 20070207 · **Author:** Sixf00t4, NPC code by Lonny Luberts
**Requires:** None (`whoshere`, `weather` optional)
**Source:** ramiusnpc0.zip from dragonprime-reborn.ca

## Summary
Creates a real player account for Ramius that always appears online in the Shades and occasionally posts taunting lines in the Shades commentary. Uses the removed `mysql_*` functions, so it does not run on PHP 7+.

## Resurrection compatibility
**Not planned for conversion.** I won't be converting this Ramius account.

## What it does
- **Install:** the first install shows a form in the Superuser module manager asking for a password for the NPC account (login `ramiusnpc`). Submitting it inserts an account named "`$God of the Underworld Ramius" (level 15, attack/defence 1000, 1000 HP, race "God") and stores its id in `npcid`. If `whoshere` is active, the NPC's location is set to the Shades.
- **Every Shades page view** (`footer-shades`):
  - At most every 5 minutes, the NPC account is refreshed: marked logged in, dead, in "The Shades", 1000 HP, and `laston` pushed 5 minutes ahead (so it shows as online). All mail sent to the NPC is deleted.
  - With a chance of about 9 in `howmuch` (1500/2000/2500/3000), Ramius posts one of 42 lines to the `shade` commentary: the three custom comments, fixed jokes, and lines that name or mock the current viewer (e.g. a "kick-me sign" on their back). One line mentions the `weather` module's current weather.
- **Uninstall:** deletes the NPC account.

## Settings
| Setting | Description | Default |
|---|---|---|
| howmuch | How much Ramius talks (A Lot 1500, A little 2000, Less 2500, Rarely 3000) | (unset) |
| comment1 | Custom commentary 1 | Is it hot in here, or is it just me? |
| comment2 | Custom commentary 2 | :pokes an imp. |
| comment3 | Custom commentary 3 | You should be getting frequent visitor rewards. |
| npcid | NPC user id | (set at install) |
| sex | NPC sex | (unset) |
| name | NPC name | `$God of the Underworld Ramius |

Hidden setting `lastupdate` stores the next refresh time.

## Player preferences
None.

## Hooks
- `footer-shades` — refreshes the NPC account and sometimes posts a comment.

## Database & files
Inserts/updates/deletes a row in `accounts`; deletes rows from `mail`; inserts into `commentary` (section `shade`). Helper file `modules/ramiusnpc/ramiusnpc.php` (update and comment functions).

## Notes
- **PHP compatibility:** uses `mysql_query()` directly (removed in PHP 7), plus unquoted keys like `$session[user][sex]` (fatal on PHP 8).
- The commentary insert puts the comment text, which includes the viewer's display name and weapon name, inside a double-quoted SQL string without escaping. A name, title or weapon containing `"` breaks the query and is an SQL injection vector if players can set such text (e.g. custom titles or weapon names).
- `howmuch` and `sex` have no defaults; with `howmuch` empty `e_rand(1,0)` is called.
- The NPC is a real, loggable account with a password set by the admin and huge stats; it can be attacked or viewed like a player depending on other modules. `sex` and `name` settings are not used for the inserted account.
- Install SQL uses `or die(...)`, so a failure stops the page.
