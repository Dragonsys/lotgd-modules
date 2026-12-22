# Top Web Games

`classic-lotgd/topwebgames.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None

## Summary
Integration with the topwebgames.com voting site: shows the server's weekly votes and rank in the character stats, a vote button that rewards a gem, and a comment link in the Lodge. The external site may no longer exist, and the vote callback is insecure.

## Resurrection compatibility
**Not planned for conversion.** Its vote callback lets anyone grant gems.

**Works on Resurrection v1.1.0, with one part lost.** The vote reward works on the server side, but the remote TWG banner image in the stats panel is blocked by the CSP. The host can lift that block by turning the page security policy off (the `csp_mode` setting), though the policy is on by default. `src/Http/SecurityHeaders.php:19` sends `img-src 'self'` (and `script-src 'self'`), so the topwebgames.com banner image cannot load. The vote link, the callback and the gem reward still need porting work, and the callback needs verification. The core paths are in the Resurrection v1.1.0 source.

## What it does
- Only active when `id` (your Top Web Games ID) is set.
- **Lodge**: "Write a Comment" link to the TWG comments form (opens in a new window).
- **Character stats**: a "Top Web Games" stat block with the TWG banner, votes and rank this week (fetched from topwebgames.com and cached 10 minutes), and either "Vote now! Gain 1 Gem" (popup link that includes the player's account id) or "Already voted this week".
- **Vote callback** (`runmodule.php?module=topwebgames`, reachable anonymously): TWG calls it with `acctid`; if that account has not yet been rewarded this week, it gets +1 gem and `lastvote` is set to now + `hours`. Outputs "OK" or "Already voted".
- The weekly reset time is read from TWG's countdown script; `voted` is cleared when the player's last vote is older than the last reset.
- Install migrates the old `accounts.lastwebvote` column into prefs and drops it.

## Settings
| Setting | Description | Default |
|---|---|---|
| id | Top Web Games ID | 0 |
| hours | Offset to Top Web Games servers (hours) | 3 |

Hidden setting `topwebprev` stores the last known reset time.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| lastvote | When did user last vote | 0000-00-00 00:00:00 |
| voted | Did user vote this week? | No |

## Hooks
- `lodge`: comment link.
- `charstats`: vote/rank stat block.

## Database & files
No tables. External URLs: `http://www.topwebgames.com/games/votes.js`, `/games/placement.js`, `/games/countdown.js`, `/in.asp`, `/comments/form.asp`, `/images/banners/88x31.gif`.

## Notes
- **Security:** the vote callback has no verification that the request came from TWG. Because the module sets `override_forced_nav` and skips the nav check for `op=twgvote`, anyone can request `runmodule.php?module=topwebgames&op=twgvote&acctid=N` (default 1) and award that account a gem each week. `acctid` is also inserted into SQL unquoted (`WHERE acctid=$id`), an SQL injection risk.
- The reset-time cache is written under key `tpowebprev` but read as `topwebprev`, so it never hits and the countdown URL is fetched on every stats render (only the module-setting fallback limits damage when the fetch fails).
- `join($c, "")` uses the old reversed argument order, which is an error on PHP 8.
- The install migration inserts the datetime value unquoted, so the SQL would fail; `unset($session...)` there has no effect (no `global`).
