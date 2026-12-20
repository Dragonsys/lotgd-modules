# Money Vault

`classic-lotgd/moneyvault.php` · **Category:** Bank · **Version:** 1.1.0 · **Author:** kickme, idea by Stick
**Requires:** None
**Source:** moneyvault.zip from dragonprime-reborn.ca

## Summary
A shared community vault in the bank: players deposit gold and gems into one common pool and can withdraw what they put in plus a borrowing allowance. Contains a real exploit (negative gold deposits); do not enable without fixing it.

## What it does
- The bank page mentions a giant vault and shows the vault's total gold and gems; "Giant vault" nav leads to the vault.
- The vault page shows what the player has put in, their debt, how much they may take out, and the vault totals.
- **Withdraw gold/gems**: allowed amount = own deposits + `overgold`/`overgems` - amount already borrowed, capped at what is in the vault (if the borrow limit is 0, the whole vault). Blank or 0 withdraws the maximum. Withdrawing beyond the deposit first uses up the deposit, then counts as debt.
- Asking for more than allowed: the guard shoots the player for `hp` percent of max hitpoints and a news line; if that kills them, they die and their gold (or gems) on hand go into the vault.
- **Deposit gold/gems**: blank or 0 deposits everything on hand. Deposits pay off debt first, then count as the player's own deposit. `maxgold`/`maxgems` are meant to cap the vault size.
- Debt is never enforced or collected.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxgold | Max gold allowed in the vault (0 = no limit) | 0 |
| maxgems | Max gems allowed in the vault (0 = no limit) | 0 |
| overgold | Max gold a user can borrow (0 = no limit beyond vault contents) | 1000 |
| overgems | Max gems a user can borrow | 1000 |
| gold | Gold in vault | 0 |
| gems | Gems in vault | 0 |
| hp | Percent of HP lost when trying to take more than allowed | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gold | Gold put in vault | 0 |
| gems | Gems put in vault | 0 |
| goldout | Gold taken from the vault (debt) | 0 |
| gemsout | Gems taken from the vault (debt) | 0 |

## Hooks
- `footer-bank` – vault description and nav on the bank page.

## Database & files
None.

## Notes
- **Security:** the gold deposit (`dgold2`) subtracts the typed POST amount from the player and adds it to the vault before checking for a negative value. Entering a negative number (e.g. -100000) gives the player that much gold, drains the vault (which can go negative) and records no debt. The gem deposit checks for negatives first and is not affected.
- With the default limits, any player can borrow up to 1000 gold and 1000 gems that other players deposited, with no repayment requirement; new characters can do the same.
- The `maxgold`/`maxgems` cap subtracts the remaining room from the amount instead of limiting the amount to the room, so the cap does not work correctly.
- `httpget(op)` uses a bare constant name (works on old PHP with a notice; an error on PHP 8).
- Typo `$gemsn` means a vault with 1–100 gems shows a blank description.
