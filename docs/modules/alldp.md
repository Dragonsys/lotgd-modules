# Donation Points for All

`classic-lotgd/alldp.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** NB-Core/modules (administrative)

## Summary
A megauser tool that gives every regular player the same number of donation points in one go and sends each of them a system mail about it.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert this donation-points tool.

## What it does
- **Grotto:** megausers see "Donation Points for Everybody" under "Mechanics". The run page also checks the megauser flag itself.
- **Main page:** lists the recipients (name and account id) and a form with Subject, Body and "How many points" (prefilled 200). The page header reads "Give out DP to staff", but the recipient list is everyone with no superuser flags, or with only the "never expire" and/or "give Grotto" flags, i.e. ordinary players, not staff.
- **Give out points now!:** after checking the form token, it sends each recipient a system mail with the subject and body (the body gets "(You have received N donation points)" appended), then adds N to `donation` for all of them in one UPDATE and shows the number of rows affected.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: Grotto link for megausers.

## Database & files
No tables. Reads and updates `accounts.donation`; sends mail through `lib/systemmail.php`. Uses `Lotgd\Security\Csrf` for the form token when the core has it.

## Notes
- On a core without `Lotgd\Security\Csrf` the handler only checks that the request is a POST (no CSRF token).
- The points value is cast to int but not checked for sign, so a negative number removes points from everyone. Only megausers can reach it.
- Mails are sent one by one before the UPDATE; on a large player base this is slow and there is no confirmation step.
- `debug($sql)` calls print the queries for users who see debug output.
