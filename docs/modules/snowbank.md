# Snow Bank

`classic-lotgd/snowbank.php` · **Category:** Village · **Version:** 2.0 · **Author:** E Stevens, JT Traub, S Brown
**Requires:** None

## Summary
A holiday-themed copy of the core bank, run by one of Santa's elves, placed in one village. It works on the same `goldinbank` balance as the real bank and adds a free daily "Give Gift" buff.

## Resurrection compatibility
**Not planned for conversion.** It is a holiday-themed copy of the bank, and I decided not to offer holiday or seasonal modules on Resurrection Enhanced.

## What it does
- Adds "The Snow Bank" to the market nav section of the village chosen in `bankloc`.
- Shows the player's balance or debt. Available actions:
  - **Withdraw** (always): enter an amount, 0 = all.
  - **Deposit / Pay off Debt**: only if `allowdep` is on.
  - **Take out a Loan / Borrow More**: if the core `borrowperlevel` setting is non-zero; up to `level * borrowperlevel` total debt. Bank money is used first, the rest is borrowed.
  - **Transfer Money**: only if `allowtx` is on and the player is at least core `mintransferlev` or has a dragon kill. Uses the core transfer limits (`transferperlevel`, `maxtransferout`, `transferreceive`), minimum transfer = player level, no self-transfer; the recipient gets a system mail.
  - **Give Gift**: costs nothing. The first gift each day gives a "Generosity" buff (20 rounds, defense x1.02); later gifts only show text.
- `giventoday` resets at new day. If the village is renamed, `bankloc` follows.

## Settings
| Setting | Description | Default |
|---|---|---|
| allowdep | Allow deposit? | No |
| allowtx | Allow transfer? | No |
| bankloc | Where does the bank appear | the capital (`villagename`) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| giventoday | Has the user given a gift today? | No |

## Hooks
- `village`: adds the bank link in the configured village.
- `newday`: resets `giventoday`.
- `changesetting`: keeps `bankloc` in step with a renamed capital.

## Database & files
No tables. Reads/updates `accounts` (`goldinbank`, `transferredtoday`) for transfers.

## Notes
- It shares the core bank balance, so with deposit and transfer off by default it mainly acts as a withdrawal/loan point plus a free daily buff.
- The transfer recipient name (`to`) is put into SQL (`login='$to'` and the `ORDER BY` in the preview) without escaping by the module, and echoed back into an HTML input without escaping.
- Typo `$leftoborrow` (undefined) in the "you may only borrow up to" message after a partial withdrawal, so the amount shows blank.
- `require_once("common.php")` at the top of a module file is unusual.
