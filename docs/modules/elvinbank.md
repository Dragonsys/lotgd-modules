# Elvin Bank

`classic-lotgd/elvinbank.php` · **Category:** Village · **Version:** 2.0 · **Author:** E Stevens, JT Traub, S Brown, adapted for Elvin City by Niksolo
**Requires:** None
**Source:** elvinbank.zip from dragonprime-reborn.ca

## Summary
"Finwe's Bank", a reskinned copy of the core bank for one village (made for an elven city), replacing the core bank there. Adds a once-a-day donation that gives a small defence buff.

## What it does
- In the `bankloc` village, the core bank link is blocked and "Finwe's Bank" is added under the market nav. It uses the player's normal `goldinbank` balance.
- **Withdraw** – always. **Take out a Loan / Borrow More** – if the core `borrowperlevel` setting is non-zero (limit level × `borrowperlevel`).
- **Deposit / Pay off Debt** – only if `allowdep` is on (default off).
- **Transfer Money** – only if `allowtx` is on (default off) and the player is at least core `mintransferlev` or has a dragon kill; uses the core transfer limits and sends the recipient a system mail.
- **Give Donation** – once per day, takes level × (dragon kills + 1) + 50 gold from the bank balance and gives a 20-round "Generosity" buff (defence × 1.02).

## Settings
| Setting | Description | Default |
|---|---|---|
| allowdep | Allow deposit? | 0 |
| allowtx | Allow transfer? | 0 |
| bankloc | Where does the bank appear | capital village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| giventoday | Has the user given a donation today? | 0 |

## Hooks
- `changesetting` – follows village renames.
- `newday` – resets `giventoday`.
- `village` – blocks `bank.php` and adds the bank link.

## Database & files
No tables; uses `accounts.goldinbank`, `amountouttoday`, `transferredtoday`.

## Notes
- **Security:** same transfer code as the core-bank copies: the POSTed `to` field goes into SQL unescaped (`ORDER BY login='$to'`, `WHERE login='$to'`), an SQL injection risk without magic quotes, and is echoed unescaped into an input value. Amounts are `abs((int))`.
- With `allowdep` off (the default) players can borrow here but cannot repay here; and because the core bank is blocked in this village, they must go to another village to deposit.
- Undefined `$leftoborrow` typo in one borrow message; the file `require`s `common.php` at the top.
