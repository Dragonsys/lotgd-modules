# Developer Test Module

`classic-lotgd/devtest.php` · **Category:** Administrative · **Version:** 1.6 · **Author:** Kevin Hatfield - Arune
**Requires:** None (links to `fixnavs` and `listproc` if active)
**Source:** devtest.zip from dragonprime-reborn.ca

## Summary
A testing page for developers that other modules can hook into, plus cheat tools for privileged testers to add or remove gold and gems. Access is controlled per player by a pref.

## Resurrection compatibility
**Not planned for conversion.** It is a cheat page for developers.

## What it does
- Access is set per player with the `developer` pref (edited in the user editor): No Access, Non Privileged, or Privileged.
- Non Privileged and Privileged players get a "Developer Test-Mod" nav in the Grotto and the village. Privileged players also get a "Testing Area" link in their character stats.
- The page shows a short description and runs the `devtest` hook so other modules can add test links.
- Privileged players additionally see:
  - **Add Gold / Add Gems** – a form where any amount is typed in and added to the character.
  - **Dump Gold / Dump Gems** – set gold or gems to 0.
  - "Fix Broken Navs" (if `fixnavs` is active) and "List MYSQL Processes" (if `listproc` is active).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| developer | Needs Privileged Developer Access? (0 No Access, 1 Non Privileged, 2 Privileged) | 0 |

Undeclared pref `message` holds the last result message.

## Hooks
- `superuser` – "Developer Tools" header and test-page nav.
- `charstats` – "Testing Area" link for privileged users.
- `village` – "Beta-Module Testing" header and test-page nav.

## Database & files
None.

## Notes
- Provides the `devtest` hook.
- The add-gold/gem forms take the raw POST value, so a privileged tester can add any amount (or a negative amount). This is intended for testers but should never be granted on a live server.
- The add-gems message shows the gold amount (`$goldamt`) instead of the gem amount.
- The "Developer Tools" and "Beta-Module Testing" nav headers are added for every player, even without access (empty headers are hidden by the core).
- The file opens with the short tag `<?`, which fails on servers with `short_open_tag` off.
- The focus script targets an element id `bet` that does not exist.
