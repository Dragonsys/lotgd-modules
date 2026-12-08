# Implant - Spatial Awareness

`improbable-island/modules/implantspatialawareness.php` · **Category:** Implants · **Version:** 2008-11-22 · **Author:** Dan Hall, based on generic speciality files by Eric Stevens et al
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A beginner combat "Implant" (specialty) in the classic LotGD style: skill levels give use points, and use points buy four combat abilities. It uses only stock specialty hooks and would run on a stock 1.1.x server with no changes (texts mention Requisition, II's name for gold).

## What it does
- Offered at the new-day specialty choice to anyone without a specialty (code `SA`).
- Each skill level gained (`incrementspecialty`) adds 1 skill; every 3rd level gives an extra use point immediately.
- New day: uses = skill / 3, plus the core `specialtybonus` setting if this is the player's specialty.
- In combat, with enough uses:
  - **Requisition Search** (1 use) – a buff that lasts the whole fight; on victory the player finds 10–40 x level extra gold and the buff is removed.
  - **Pressure Points** (2) – attack x1.2 for 10 rounds.
  - **Nimble** (3) – defence x1.4 for 10 rounds.
  - **StandStill** (5) – one round of 5–10 extra hits, each 50–100% of the player's attack.
  - With too few uses, a flavour "bluff" buff that does nothing.
- Dragon kill resets skill and uses to 0.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Spatial Awareness | 0 |
| uses | Uses of Spatial Awareness allowed | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer and confirm the implant.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers `SA`.
- `incrementspecialty` – skill gain and bonus uses.
- `newday` – recompute uses.
- `fightnav-specialties` – ability links in fights.
- `apply-specialties` – applies the buffs and deducts uses.
- `battle-victory` – Requisition Search payout.
- `dragonkill` – reset.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `SA`.

## Notes
- Unlike stock specialties, skill is reset on every dragon kill.
- The Requisition Search buff has `rounds => -1`; if the player flees or dies it is not stripped by this module and could carry into the next won fight.
