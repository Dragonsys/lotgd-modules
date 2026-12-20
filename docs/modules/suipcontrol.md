# Superuser IP Access Control

`classic-lotgd/suipcontrol.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
Restricts each superuser's admin powers to a list of IP addresses or subnets they set in their module prefs. From an unknown IP, they can email themselves a one-time code to temporarily authorize that IP.

## What it does
- On the core `check_su_access` check, compares the visitor's IP against the superuser's `ips` pref (prefix match; entries separated by commas, semicolons, spaces or tabs; e.g. `192.168.1.` matches the whole /24).
- No match and not the `tempip`: superuser access is disabled for that request and a form is shown explaining the block, with an "Email temp authorization code" nav.
- "Email" generates a 32-character code (if none pending), stores it in `tempauthorize`, and mails it to `authemail` (filled from the account email if empty) using PHP `mail()`.
- Entering the correct code sets `tempip` to the current IP and clears the code; the user is redirected to where they were. `tempip` is cleared again once they log in from a listed IP.
- When access is allowed, a warning is shown if `authemail` differs from the account's email address.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| ips | IPs from which you might sign on (partial IPs match a subnet) | the current request's first three octets |
| tempauthorize | Temporary authorization code (view only) | (empty) |
| tempip | Temporarily authorized IP | (empty) |
| authemail | Temp authorization email address | (empty) |

## Hooks
- `check_su_access`: performs the IP check.
- `prefs-save`: registered but not handled in `dohook` (does nothing).

## Database & files
None. Sends email with PHP `mail()`.

## Notes
- Uses `split()` (removed in PHP 7) and `each()` (removed in PHP 8); the module fatals on modern PHP.
- The `ips` default is computed from `$_SERVER['REMOTE_ADDR']` inside `getmoduleinfo`, so for a superuser who has never saved this pref, the default appears to match whatever /24 they are currently on, giving no protection until the pref is actually saved.
- The code generator uses `e_rand(0, strlen($text))`, which can pick one past the end and yield a shorter code; `e_rand` is not a cryptographic RNG.
- After a correct code, `redirect(httpget("return"))` follows the `return` value without validation; it is normally the page the user was blocked on.
- `authemail` is empty by default, so the mismatch warning shows on every allowed superuser page until it is set.
