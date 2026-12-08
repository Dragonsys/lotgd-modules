# Implant - Tesla Frame

`improbable-island/modules/implantteslaframe.php` · **Category:** Implants · **Version:** 2008-11-22 · **Author:** Dan Hall, based on generic speciality files by Eric Stevens et al
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
An advanced combat "Implant" (specialty) for players with 8+ dragon kills: it charges up as fight rounds pass and can be discharged as a one-round damage shield that reflects the opponent's damage. Uses only stock specialty hooks, so it would run on stock 1.1.x core.

## What it does
- Offered at the new-day specialty choice only to players with at least 8 dragon kills (code `TF`). Choosing it sets charge 0 and max charge 10.
- Charge: each time the fight nav is drawn, the module counts rounds fought since the last click (via a hidden 1000-round `charge` buff) and adds them to `charge`, capped at `maxcharge`.
- Fight navs:
  - **Partial Discharge** (needs charge 5+) – halves the charge, then applies a 1-round damage shield of ceil(remaining charge / 10).
  - **Full Discharge** (needs 10+) – applies a 1-round damage shield of ceil(charge / 10) and sets charge to 0.
  - Each discharge raises `maxcharge` by 1, so the implant grows with use.
- The shield only does damage if the opponent hits the player that round.
- Dragon kill resets charge to 0 and max charge to 10.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| charge | Current charge | 0 |
| maxcharge | Maximum charge | 0 |

## Hooks
- `choose-specialty`, `set-specialty` – offer (8+ DKs) and initialise.
- `specialtynames`, `specialtymodules`, `specialtycolor` – registers `TF`.
- `fightnav-specialties` – charge bookkeeping and discharge links.
- `apply-specialties` – applies the shield buff.
- `dragonkill` – reset.
- `battle-victory` – registered but not handled.

## Database & files
No tables. Uninstall clears `specialty` for accounts with `TF`.

## Notes
- `set-specialty` checks a `mindk` setting that is not defined (reads as 0), so that check does nothing.
- `$roundsplayed` is undefined on the first fight-nav draw (PHP notice; treated as 0).
- With charge 10–19, Partial and Full both give a damage shield of 1 (Partial halves first, then rounds up), so Partial is only weaker at higher charges.
- The hidden `charge` buff is never stripped at the end of a fight, so rounds keep counting across fights until it expires or the day resets buffs.
- "Without guard" variants (cases 3 and 4) exist in the apply code but their navs are commented out.
