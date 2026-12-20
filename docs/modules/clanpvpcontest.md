# Clan PvP Contest

`classic-lotgd/clanpvpcontest.php` · **Category:** Clan · **Version:** 1.0 · **Author:** Qwyxzl
**Requires:** None (rewards need Clan Vault)
**Source:** Clans__clanpvpcontest.zip from dragonprime-reborn.ca

## Summary
Runs a recurring contest in which clans compete for the most PvP wins. Contests last `duration` game days, separated by a `truce` period, and the winning clan can get gold and gems paid into its Clan Vault.

## What it does
- **Cycle**: on install the module waits `truce` days (default 4), then starts the first contest. A contest runs `duration` days (default 28); at the end the leading clan is declared winner and a new truce starts. At the end of each truce the stats table is wiped and recreated with every current clan member (non-applicant).
- **Counting wins**: on every PvP win (or loss, credited to the defender) the winner gets +1 in the contest table, if they are in a clan. Wins against clanmates count only if `allowsame` is on; wins against clanless players count only if `allownon` is on.
- **Login page** (`index`): shows the current leader (or last winner) with its win count and, if `display` is on, days until the contest ends or the next begins.
- **Village description**: during the truce, the village set in `where` announces the winning clan.
- **Hall of Fame**: "PvP wins by Clan" ranks clans by total wins (`hofnum` per page).
- **Clan hall**: members get "PvP Rankings", showing the clan's total wins, its rank, and the per-member list (`clannum` per page).
- **Rewards**: if Clan Vault is active, the winning clan gets `goldreward` gold added to its vault, capped by the vault's maximum. Gem rewards do not work (see Notes).
- New members are added to the table when promoted from applicant; a player who founds a clan during a contest is added the next time they view a clan page.

## Settings
| Setting | Description | Default |
|---|---|---|
| duration | How long should the contest run in game days? | 28 |
| truce | How many game days between contests? | 4 |
| goldreward | How much gold do the winners get? (Clan Vault only) | 1000 |
| gemreward | How many gems do the winners get? (Clan Vault only) | 25 |
| allowsame | Allow wins for attacking clanmates? | 0 |
| allownon | Allow wins for attacking people with no clans? | 1 |
| display | Display the number of days till next switch? | 1 |
| where | Where to display winner? | the main village |
| hofnum | Results per page in the HoF page | 50 |
| clannum | Results per page in the clan page | 25 |
| howlong | Days into the current contest or truce (view only) | 0 |
| hazcontest | True during a contest, false during the truce (view only) | 0 |
| first | Waiting for the first contest (view only) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| founded | Did the player just found a clan? | 0 |

## Hooks
- `index`: leader/winner and countdown on the login page.
- `newday-runonce`: advances the day counter and switches between contest and truce.
- `pvpwin`, `pvploss`: credit a win to the attacker or defender.
- `clan-setrank`: adds a newly accepted member to the table.
- `process-createclan`, `footer-clan`: add founders; "PvP Rankings" nav.
- `footer-hof`: "PvP wins by Clan" nav.
- `village-desc`: winner announcement.

## Database & files
Table `clanpvpcontest` (acctid, clanid, wins), created when the first contest starts and dropped/recreated each cycle; dropped on uninstall. Writes Clan Vault objprefs `vaultgold`/`vaultgems` on `clans`.

## Notes
- The gem reward never pays: the check is `get_module_setting("clanvault", "allowgoldinvault")` (arguments reversed), and the amount is read from Clan Vault's settings instead of this module's `gemreward`.
- The gold reward is gated on Clan Vault's `allowgoldinvault` setting.
- Page links on the clan rankings page point to `op=hof` instead of `op=clan`; the HoF page links contain a stray undefined `$subop`.
- A player who rejoins the same clan during a contest triggers a duplicate-key insert (silently fails, harmless).
- Leaders with zero wins can be "winner" if no PvP happened; ties are broken by fewer members, then name.
