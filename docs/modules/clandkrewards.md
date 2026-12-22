# Clan Automatic DK Rewards

`classic-lotgd/clandkrewards.php` · **Category:** Clan · **Version:** 1.1.2 · **Author:** Nicholas Moline
**Requires:** clanvault (no version given)
**Source:** Clans__clandkrewards0.zip from dragonprime-reborn.ca

## Summary
Pays clan members a reward of gold and/or gems from the clan vault (clanvault module) after each dragon kill, with an optional extra bonus for fast DKs. Clan leaders set the amounts.

## What it does
- **Clan hall** (leaders, main page): "Automatic Reward Setup" with a toggle and a form for:
  - gold and gems to give per dragon kill;
  - extra gold and gems for "multiple DKs within 24 hours".
- **New day**: on the first new day after a dragon kill (age 1, at least one DK), the configured amounts are taken from the clan vault and given to the player. If the last recorded time is less than 24 hours ago the bonus amounts are added. If the vault has less than the reward, the player gets what is there (nothing if it is empty), with a message explaining it.
- Officers and leaders (other than the player) who have clanvault's `showNot` preference on get a system mail with the amounts and the remaining vault balance.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| lastdkctime | Unix time used for the 24-hour bonus check | 0 |

Clan preferences (`prefs-clans`):

| Preference | Description | Default |
|---|---|---|
| autoStipend | Automatically reward users who have a dragon kill | 0 |
| autoAmountGold | Gold to give per DK | 0 |
| autoAmountGems | Gems to give per DK | 0 |
| daydkbonusgold | Extra gold per DK for multiple DKs in 24 hours | 0 |
| daydkbonusgems | Extra gems per DK for multiple DKs in 24 hours | 0 |

## Hooks
- `newday`: pays the reward and updates `lastdkctime`.
- `footer-clan`: setup link for leaders.

## Database & files
Reads and updates clanvault's `vaultgold`/`vaultgems` clan objprefs.

## Notes
- **The on/off toggle is never checked**: rewards are paid whenever amounts are set, even with AutoRewards turned off.
- `lastdkctime` is updated on every new day, not only after a DK, so for an active player the "multiple DKs in 24 hours" bonus is paid on nearly every DK.
- The bonus-gems value is only saved when the bonus-gold field is numeric (copy-paste typo).
- The `save` step does not check leader rank again; it trusts the clan hall link. Negative amounts are accepted but simply result in no payment.
