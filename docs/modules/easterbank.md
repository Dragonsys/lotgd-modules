# Easter Bank

`classic-lotgd/easterbank.php` · **Category:** Village · **Version:** 1.1 · **Author:** CortalUX
**Requires:** None (designed to go with Easter Town)
**Source:** easterpack.zip from dragonprime-reborn.ca

## Summary
"Whitton's Egg Bank", a reskinned copy of the core bank (based on Shannon Brown's icebank) for the Easter Town village, where the core bank is blocked. It works on the same `goldinbank` balance as the normal bank.

## Resurrection compatibility
**Not planned for conversion.** I'm not offering holiday or seasonal modules on Resurrection Enhanced, and this Easter bank is one.

## What it does
- Adds "The Egg Bank" under the market nav in the village set by `bankloc`. If Easter Town is active, `bankloc` is forced to Easter Town's village name on every village visit.
- Options (all operate on the player's normal bank balance):
  - **Withdraw** – always available.
  - **Take out a Loan / Borrow More** – shown when the core `borrowperlevel` game setting is non-zero; limit is level × `borrowperlevel`.
  - **Deposit / Pay off Debt** – only if `allowdep` is on (default off).
  - **Transfer Money** – only if `allowtx` is on (default off) and the player is at least core `mintransferlev` or has a dragon kill. Uses the core transfer limits (`transferperlevel`, `maxtransferout`, `transferreceive`) and sends the recipient a system mail.
- Install: copy the module files to `modules/` and activate (readme in `modules/easterbank/easterpack/readme.txt`).

## Settings
| Setting | Description | Default |
|---|---|---|
| allowdep | Allow deposit? | 0 |
| allowtx | Allow transfer? | 0 |
| bankloc | Where does the bank appear? (overridden if eastertown is installed) | capital village name |

## Player preferences
None.

## Hooks
- `changesetting` – follows renames of the capital's village name.
- `village` – adds the bank link in the bank's village.

Provides hooks `easterbank-text` and `easterbank-footer` for other modules.

## Database & files
No tables; uses `accounts.goldinbank`, `amountouttoday`, `transferredtoday`. Readme in `modules/easterbank/easterpack/readme.txt`.

## Notes
- **Security:** the transfer pages put the POSTed `to` field into SQL unescaped (`ORDER BY login='$to'` in transfer2 and `WHERE login='$to'` in transfer3), an SQL injection risk on PHP without magic quotes. The re-displayed `to` value is also echoed into an HTML attribute unescaped. Amounts are `abs((int))`, so negative transfers are not possible.
- Typo `$leftoborrow` (undefined variable) in one borrow message.
- Withdraw and loan are available even when `allowdep` is off, so players can borrow but not repay here (they can repay at a normal bank elsewhere).
