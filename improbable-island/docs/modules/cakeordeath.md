# Cake Or Death

`improbable-island/modules/cakeordeath.php` · **Category:** Village · **Version:** 2009-10-02 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A joke stall in the AceHigh outpost that hands out free cake. A global counter decides who gets the poisoned slice: every 100th cake (by default) is "FailCake".

## What it does
- "Cake Or Death" appears in the village fight nav only when the player is in "AceHigh" (hook condition).
- The stall promises a 99% chance of cake. Choosing "CAKE!":
  - If the server-wide `counter` is above 0: the player gets the **Full Of Cake** buff (10 rounds, attack and defence x1.1) and the counter drops by 1.
  - When the counter reaches 0: the player gets **Full Of FailCake** (permanent buff, -10 hitpoints each combat round), the counter resets to 100, and the `medals` module (if active) awards "Failcake Fancier".
- No cost and no daily limit; a player can eat cake repeatedly, which also lets them push the counter down on purpose.

## Settings
| Setting | Description | Default |
|---|---|---|
| counter | Slices of cake left before DEATH | 100 |

## Player preferences
None.

## Hooks
- `village` (location "AceHigh" only) – adds the stall nav.

## Database & files
None.

## Notes
- Uses the `medals` module (Improbable Island) when active; otherwise runs on stock core if a village called "AceHigh" exists. To use elsewhere, change the location in the hook condition and reinstall.
- The reset always goes to 100 regardless of the admin's chosen `counter` value.
- The FailCake buff has `rounds` = -1; how long it lasts depends on core buff handling (normally until it is stripped at a new day).
