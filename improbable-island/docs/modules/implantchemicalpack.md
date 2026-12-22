# Implant - Chemical Pack

`improbable-island/modules/implantchemicalpack.php` · **Category:** Implants · **Version:** 2009-07-05 · **Author:** Dan Hall, based on generic speciality files by Eric Stevens et al
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A specialty (II calls specialties "Implants") that charges up as the player takes damage and spends the charge on attack, defence and regeneration buffs in combat. Uses only stock specialty hooks and should run on a stock server with little or no change.

## What it does
- Offered at new day to players without a specialty (code `CP`), with no dragon-kill requirement. Choosing it sets charge 0 and max charge 1000.
- **Charging**: at the end of every combat round the player gains charge equal to the percentage of HP missing (e.g. at half HP, +50), up to max charge.
- **Fight menu**: shows "Chemical Pack (charge/max)" and a set of charge bars, and offers:

| Ability | Cost | Effect |
|---|---|---|
| Adrenaline Lv 1 | 800 | attack ×1.1, 5 rounds |
| Painkillers Lv 1 | 800 | defence ×1.1, 5 rounds |
| StimPack Lv 1 | 1000 | regen max HP/30 per round, 5 rounds |
| Adrenaline Lv 2 | 2000 | attack ×1.2, 7 rounds |
| Painkillers Lv 2 | 2000 | defence ×1.2, 7 rounds |
| StimPack Lv 2 | 2500 | regen max HP/15 per round, 7 rounds |
| Chemical High | 6000 | attack and defence ×1.4, regen max HP/10, 10 rounds |

  Level 1 and level 2 of the same ability cannot run at the same time.
- **Growth**: each use raises max charge by current charge / 50 (before the cost is taken), so the higher tiers unlock with use.
- Uninstall resets everyone with this specialty so they choose again.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| charge | Chemical Pack charge points | 0 |
| maxcharge | Maximum charge points | 1000 |
| rounds | Temporary number that helps calculate charge amount (unused) | 0 |

## Hooks
- `choose-specialty`, `set-specialty`, `specialtynames`, `specialtymodules`, `specialtycolor` – standard specialty registration.
- `fightnav-specialties` – charge display and ability navs.
- `apply-specialties` – applies the chosen buff and spends charge.
- `endofround` – adds charge from missing HP.
- `startofround`, `endofpage` – registered but not handled.

## Database & files
None.

## Notes
- Charge is never reset at new day or dragon kill, only when the specialty is chosen again.
- `apply-specialties` does not check that the player has enough charge. The fight links are only offered when there is enough, so charge could go negative only by bypassing them.
- The `endofround` hook runs for every player, not only Chemical Pack users, so all players accumulate charge in this module's prefs (harmless, but extra pref writes every round).
