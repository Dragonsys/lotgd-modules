# Class - Wizard

`improbable-island/modules/class_wizard.php` · **Category:** Classes · **Version:** 2008-11-22 · **Author:** Dan Hall, based on generic speciality files by Eric Stevens et al, text modifications by Cousjava
**Requires:** None declared (its out-of-combat links point to the `implantlaser` module)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A specialty (code `WS`) for players with 5 or more dragon kills: they cast damaging spells in combat, paid from a daily energy pool and then from a non-refilling reserve. It is a reskin of Improbable Island's head-mounted laser implant and has several serious bugs.

## What it does
- **Choosing:** offered at the new-day specialty choice only to players with at least 5 dragon kills. Picking it resets the energy prefs to their defaults (daily 100, reserve 500).
- **New day:** daily energy (`primary`) is set to level x 2 + 20; casting is switched off. The reserve (`secondary`) never refills.
- **Spell power:** the player sets a power level (in "Kw"/"thaums"). In the forest, village and world map the nav shows energy and power with increase/decrease links; in combat there are start/stop casting and increase/decrease links.
- **Casting:** while on, a minion buff hits the enemy each round for ceil(power/2) to ceil(power x 2) damage. Each round costs power energy, taken from daily energy first and then from the reserve. When both are gone, casting stops.
- **Dragon kill:** daily energy, reserve and status are all set to 0.
- **Uninstall:** clears the specialty of every player who had it.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| primary | Energy replenished at newday | 100 |
| secondary | Energy left in the body; not replaceable | 500 |
| status | Spells being cast (1) or not (0) | 0 |
| powerlevel | Currently selected spell power | 1 |

## Hooks
Hooks marked * only fire for players whose specialty is `WS`.
- `choose-specialty`, `set-specialty`, `specialtynames`, `specialtycolor`, `specialtymodules` – standard specialty registration.
- `newday`* – refills daily energy, stops casting.
- `fightnav-specialties`* – charges energy for rounds fought, shows the combat links.
- `apply-specialties`* – handles increase/decrease/on/off from the combat links.
- `battle-victory`*, `battle-defeat`* – stop casting and charge energy.
- `forest`*, `village`*, `worldnav`* – energy display and power links; village and world map also stop casting.
- `dragonkill` – empties energy.

## Database & files
None. Uninstall updates `accounts.specialty`.

## Notes
- **Wrong module in links:** all out-of-combat increase/decrease links and the run page's links use `runmodule.php?module=implantlaser`, not `class_wizard`. Without the `implantlaser` module they lead nowhere; with it, they change that module's prefs instead.
- **Energy drain bug:** `battle-victory`/`battle-defeat` compute rounds from the buff `headlaser-roundtrack`, which this module never creates, so `rounds` is empty and the player is charged power x 1001 energy whenever a fight ends with casting on. That wipes the daily pool and much of the lifetime reserve in one fight.
- `specialtymodules` maps `WS` to `classwizard`, which is not this module's name (`class_wizard`), so core code that looks up the specialty's module by that map will not find it.
- The `dragonkill` hook has no specialty condition, so it zeroes these prefs for every player; harmless for others but it also wipes a wizard's "permanent" reserve on each dragon kill.
- The "decrease" combat message says "increased".
- Leftover laser code: newday strips buff `headlaser`.
- Uses the `worldnav` hook and a `worldmapen` return link (Improbable Island world map). Otherwise it uses stock specialty hooks and could be made to run on stock core after fixing the module name in the links.
