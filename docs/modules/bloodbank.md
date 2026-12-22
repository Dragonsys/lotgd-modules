# Blood Bank

`classic-lotgd/bloodbank.php` · **Category:** Village · **Version:** 2.0 · **Author:** E Stevens, JT Traub, S Brown
**Requires:** None

## Summary
A vampire-themed copy of the core bank for a second village (written for Esoterra). Players can withdraw, borrow, optionally deposit and transfer, and give blood once a day for a small defence buff.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert the Blood Bank.

## What it does
- Adds "The Blood Bank" under the market nav in the village set by `bankloc` (default the capital).
- Uses the player's normal bank balance (`goldinbank`), so it is another branch of the same account, not a separate bank.
- **Withdraw** – take out any amount up to the balance (0 or blank = all).
- **Take out a Loan / Borrow More** – shown when the core `borrowperlevel` game setting is non-zero; total borrowing is limited to level x `borrowperlevel` (default 20). Withdraws remaining balance first, then borrows the rest.
- **Deposit / Pay off Debt** – only if `allowdep` is on.
- **Transfer Money** – only if `allowtx` is on and the player is at least level `mintransferlev` (core setting, default 3) or has a dragon kill. Uses the core transfer limits: `transferperlevel` per recipient level, `maxtransferout` x sender level per day, `transferreceive` transfers per recipient per day, minimum = sender's level. Recipient gets a system mail. Partial name search with confirmation.
- **Give Blood** – once per day: buff "Generosity", defence x1.02 for 20 rounds. `giventoday` resets on new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| allowdep | Allow deposits | 0 |
| allowtx | Allow transfers | 0 |
| bankloc | Village where the bank appears | game's village name (capital) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| giventoday | Has the user given blood today | 0 |

## Hooks
- `changesetting` – follows the capital if the village is renamed.
- `newday` – resets `giventoday`.
- `village` – adds the bank link in the configured village.

## Database & files
None. Updates the core `accounts` table for transfers.

## Notes
- If you put this in the same village as the core bank, players simply get two doors to one account.
- **Security:** `op=transfer3` puts the POSTed `to` login straight into SQL (`WHERE login='$to'`). It is a hidden/select form field, which the player can change before submitting: SQL injection. `op=transfer2` also puts the POSTed `to` text unescaped into its ORDER BY and echoes it unescaped into an input value.
- Typo `$leftoborrow` means the "Additionally, you ask to borrow X gold" message shows a blank amount.
- Includes `common.php` at file load.
