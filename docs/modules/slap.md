# Slap Challenge

`classic-lotgd/slap.php` · **Category:** General · **Version:** 1.3 · **Author:** Josh Elwell - Sanctum
**Requires:** None
**Source:** slap.zip from dragonprime-reborn.ca

## Summary
A dueling-glove PvP challenge: a player who finds a glove can "slap" others from their bio page, which mails them a challenge; if accepted, the challenged player logs out and the challenger can attack them from the PvP list regardless of level. The module is very buggy (much of the challenge bookkeeping never works) and has a PHP 8 fatal error in a forest hook.

## Resurrection compatibility
**Not planned for conversion.** The core PvP already covers it.

## What it does
- **Finding the glove:** players with at least `mindk` DKs have a 1 in `chance` chance (default 1 in 100) after each forest victory to find a "`glove` Glove".
- **Slapping:** on another player's bio a glove owner gets **Slap User**. This adds news, mails the target ("go to their bio and slap them back, then log out to the fields"), stores the slapper's login in the target's `beenslapped` pref, and remembers the target in a short history so the same person cannot be slapped twice in a row.
- **Responding:** the slapped player sees **Accept Challenge** / **Deny Challenge** on the slapper's bio. Accept sets `inchallenge`; on logout the slapper is mailed that they may now attack.
- **Fighting:** on the PvP page, a player who has slapped someone gets **Attack <name>** (target must be alive; if `offline` is on, also logged out). It uses one PvP fight and standard PvP victory/defeat handling, plus news. Won/lost counts are shown on the bio.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxslaps | Max slaps a day | 5 |
| chance | Chance of finding the glove (1 in N) | 100 |
| glove | Name/type of glove | empty |
| mindk | Minimum DKs to find the glove | 10 |
| challengetimeout | Seconds before the user shows on the regular PvP list again (declared incorrectly, so not a real setting) | 900 |
| offline | Target must be offline to be fought | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| glove | Has a glove | 0 |
| slapped | Times slapped others today | 0 |
| slappinghistory | Last players slapped (view only) | empty |
| beenslapped | Login of the challenger | empty |
| slapswon | Slap challenges won | 0 |
| slapslost | Slap challenges lost | 0 |
| inchallenge | In a challenge | 0 |
| loggedout | Time logged out for challenge (view only) | empty |

## Hooks
- `bioinfo`: Slap / Accept / Deny navs.
- `newday`: resets daily slap count and history.
- `biostat`: won/lost counts.
- `battle-victory` (registered twice): glove find.
- `player-logout`: mails the challenger.
- `footer-pvp`: Attack link.
- The code also handles `player-login` and `pvpmodifytargets`, but those hooks are never registered.

## Database & files
Reads and updates `accounts`, reads `module_userprefs`; sends system mail.

## Notes
- **PHP 8:** the forest `battle-victory` handler uses `$session[user][dragonkills]` with bare-word keys, which is an undefined-constant fatal error on PHP 8, breaking every forest win while the module is active.
- The daily limit compares an undefined `$n`, so `maxslaps` is never enforced (only the "already slapped" history applies).
- In battle, `$id` is empty (the fight link carries no id), so the opponent's won/lost counts and `beenslapped` are written to the wrong account; the prefs are also misspelled (`inchallange`, `slap2won`), so the challenge state is never cleared.
- The logout mail uses `db_fetch_assoc($row)` and an undefined `$name`, so it is sent to nobody useful; the SQL uses the unprefixed `accounts` table.
- The Deny link is malformed (`$ret=$ret` without `&`) and Deny prints "You have accepted the challenge".
- `biostat` shows the viewer's own counts, not the bio owner's, and puts `httpget('char')` into SQL unescaped (protected only by forced navigation).
- If the target is invalid, `fight1` still subtracts a PvP fight and starts a battle with no opponent.
- With `chance` = 1 the glove can never be found (`e_rand(1,1) == 0`).
- Defines a global `challenge_target()` function, which may clash with other modules.
