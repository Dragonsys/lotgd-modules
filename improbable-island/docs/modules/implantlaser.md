# Implant - Skull-Mounted Laser

`improbable-island/modules/implantlaser.php` · **Category:** Implants · **Version:** 2008-11-22 · **Author:** Dan Hall, based on generic speciality files by Eric Stevens et al
**Requires:** None declared (world map navs need II's `worldmapen`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A battery-powered specialty (code `HL`) for players with 5+ dragon kills: a head-mounted laser that deals extra damage every round while switched on, at an adjustable power level. Uses stock specialty hooks and could run on a stock server with little change.

## What it does
- Offered at new day to players with at least 5 dragon kills and no specialty. Choosing it resets both batteries to their defaults (primary 100, secondary 500).
- **Batteries**: the primary battery is recharged every new day to level×2 + 20. The secondary battery is not recharged and must last; it is drained only when the primary runs out.
- **Power level**: adjustable in 1 kW steps from the village, forest, world map (via this module's page) or in a fight. No upper limit.
- **In a fight**: while off, "Turn on laser" is offered if total battery exceeds the power level. Switched on, it adds a minion hit of ceil(power/2) to ceil(power×2) damage every round. Battery drain is power × rounds played, worked out after the fact from a 1000-round tracking buff. The laser switches itself off after each victory or defeat, and is turned off when visiting the village or world map and at new day.
- **Dragon kill**: both batteries and status set to 0.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| primary | Power left in the battery replenished at new day | 100 |
| secondary | Power left in the main, non-replaceable battery | 500 |
| status | Laser on (1) or off (0) | 0 |
| powerlevel | Current selected power output | 1 |

## Hooks
- `choose-specialty`, `set-specialty`, `specialtynames`, `specialtymodules`, `specialtycolor` – specialty registration.
- `fightnav-specialties` – battery accounting and fight navs.
- `apply-specialties` – on/off and power changes in combat.
- `battle-victory`, `battle-defeat` – final battery drain and auto-off.
- `newday` – recharges the primary battery.
- `forest`, `village`, `worldnav` – battery/power navs; village and world map also switch the laser off.
- `dragonkill` – empties batteries.

Most hooks are registered with a condition so they only run for `HL` players.

## Database & files
None.

## Notes
- **Balance**: power has no cap and drain is charged only after rounds are fought, then clamped at 0. A player can raise power to just below their total battery, switch on and fight a whole battle at very high damage for at most the battery they had.
- After the battle the drain overflow logic differs from the in-fight logic: it subtracts the full power×rounds from the secondary battery instead of only the shortfall.
- After a dragon kill both batteries are 0 until the player picks a specialty again; the new-day recharge refills only the primary.
- The `dec` op does not stop power going below 1; it relies on the nav only being shown above 1.
- Text calls it "Head-Mounted Laser" in places.
