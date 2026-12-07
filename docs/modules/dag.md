# Dag Durnick Bounties

`modules/dag.php` · **Category:** Inn · **Version:** 1.3 · **Author:** Darrel Morrone; updates by Andrew Senger, JT Traub, and Eric Stevens
**Requires:** None

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
Core bounty system. Players pay Dag Durnick in the inn to put a gold bounty on another player's head, and whoever kills that player in PvP collects it. Only useful when PvP is enabled.

## What it does
- **Inn:** when the game setting `pvp` is on, the inn description mentions Dag and a "Talk to Dag Durnick" nav appears under "Things to do".
- **Talking to Dag:** he tells you the total open bounty currently on your own head, and offers "Check the Wanted List" and "Set a Bounty".
- **Wanted List:** a table of open bounties (amount, level, name, location or "Online", sex, alive, last on). Multiple bounties on the same person are summed. Sortable by level (default, then amount) or by amount. Bounties whose target account no longer exists are closed while building the list.
- **Set a Bounty:** you type part of a name (fuzzy `LIKE` match on each letter; more than 100 matches is refused, 2-100 gives a pick list). Rules:
  - At most `maxbounties` bounties set per day (pref `bounties`, reset on new day).
  - Target cannot be yourself or a locked account, and must be at least level `bountylevel` and not still under new-player PvP immunity (`pvpimmunity` days / `pvpminexp`, unless they have a DK or have killed a player).
  - Amount must be at least `bountymin` x target level, and the target's total open bounty after adding it must not exceed `bountymax` x target level.
  - You pay the amount plus `bountyfee` percent (fee is reset to 10 if set outside 0-100).
  - The bounty becomes active at a random time up to 4 hours later, so it does not show on the list or pay out until then.
- **Collecting:** on a PvP win, all active open bounties on the victim are paid to the winner, announced in the news, and added to the PvP message. Bounties the winner set themselves are not paid; Dag keeps them (they stay open).
- Bounties on a player are closed (winner recorded as "Green Dragon") when that player kills the dragon or the character is deleted.
- **Admin (Superuser > Module Configurations > "Dag's Bounties", needs SU_EDIT_USERS):** works even when the module is deactivated. Shows the open bounty list, a form to add a bounty with no cost (setter 0, shown as "Green Dragon"), views of all/open/closed bounties with sort navs, a search form by setter/winner/target name, and a "Close" link per open bounty. Closed bounties older than `expirecontent`/10 days are deleted each time the admin page loads.

## Settings
| Setting | Description | Default |
|---|---|---|
| bountymin | Minimum amount per level of target for bounty | 50 |
| bountymax | Maximum amount per level of target for bounty | 200 |
| bountylevel | Minimum player level for being a bounty target | 3 |
| bountyfee | Percentage of bounty kept by Dag Durnick (charged on top of the bounty) | 10 |
| maxbounties | How many bounties can a person set per day | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bounties | Bounties set today | 0 |

## Hooks
- `inn-desc` — adds the line about Dag sulking in the corner (PvP on only).
- `inn` — adds the "Talk to Dag Durnick" nav (PvP on only).
- `superuser` — adds the "Dag's Bounties" admin nav.
- `newday` — resets the `bounties` pref to 0.
- `pvpwin` — pays out bounties on the defeated player.
- `dragonkill` — closes open bounties on the dragon slayer.
- `delete_character` — closes open bounties on the deleted character.
- `showsettings` — appends this module's settings as view-only entries on the game settings page.
- Calls a custom hook `dagnav` on every Dag page so other modules can add navs.

## Database & files
- Creates table `bounty` (bountyid, amount, target, setter, setdate, status 0=open/1=closed, winner, windate) on install if it does not exist; dropped on uninstall.
- On install, migrates an old `accounts.bounty` column into the table and an old `accounts.bounties` column into module prefs, then drops those columns.
- Code is split into `modules/dag/install.php`, `dohook.php`, `run.php`, `misc_functions.php` (admin page, sort helpers, PvP payout).

## Notes
- Security: the admin search form puts the posted setter/winner/target text straight into `LIKE '...'` queries without escaping (SQL injection, admin-only page).
- Admin bounty list: `$loggedin` is never set and `location` is not selected, so the Location column is always blank there.
- In the admin multi-match form the allowed nav lacks `&admin=true` while the form action has it.
- "Return to Bounty Home" links to `op=bounties`, which is not a handled op (it just shows the default admin page).
- Install and the `showsettings` hook use `each()`, which was removed in PHP 8. The table is created with the old `Type=INNODB` syntax, which newer MySQL rejects.
