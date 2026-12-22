# Advance Village Statue

`classic-lotgd/astatue.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Simon Welsh, based on Village Statue by Eric Stevens
**Requires:** None (uses cities and stocks if active)
**Source:** astatue.tar.gz from dragonprime-reborn.ca

## Summary
An extended version of the core village statue: each village shows a statue of its latest dragon slayer, which takes several days to build. Players can examine it and may clumsily break it, with penalties.

## Resurrection compatibility
**Not planned for conversion.** The statue stays in the archive; I'm not converting it.

## What it does
- **Village description**: in the capital the statue is of the last player to kill the dragon (`hero`); in other villages (with cities) it is of the last dragon slayer whose home city is that village. With no hero it is the "ancient hero MightyE".
  - For the first `days` new days (default 5) after a new hero the statue is "being erected"; after that it stands.
  - An "[Examine Statue]" link is shown after the description.
- **Examine Statue**: with `chance`% (default 50) the player smashes it:
  - in the capital, if `stocks` is on and the stocks module is active, the player is put in the stocks;
  - optionally loses all gold (`gold`) and/or all gems (`gems`), `charm` charm (default 5), and hitpoints (`hitpoints`);
  - a news line is posted and the statue's build time restarts.
  Otherwise the player just admires it.
- **Home page**: "The most recent hero of the realm is …" if `showonindex` is on.
- Players can turn the statue off for themselves with the `see` pref.

## Settings
| Setting | Description | Default |
|---|---|---|
| hero | Who the main statue is of (account id) | (empty) |
| villagehero | Statue hero per village (view only, serialized) | empty array |
| days | Days until a new statue is finished (1–10) | 5 |
| time | Days the statue has been under construction | 0 |
| showonindex | Show the last dragon kill on the home page? | Yes |
| adestroy | Allow user to destroy statue? | Yes |
| stocks | If user breaks statue put them in the stocks? | Yes |
| chance | Chance of breaking the statue (%) | 50 |
| gold | Lose gold when breaking statue? | No |
| gems | Lose gems when breaking statue? | No |
| charm | Amount of charm to lose | 5 |
| hitpoints | % of hitpoints to lose (1–100) | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| see | Show Statue for user | Yes |

## Hooks
- `village-desc`: statue text and examine/break logic (in `modules/astatue/dohook_village-desc.php`).
- `dragonkill`: sets the new hero (capital and home city).
- `namechange`: clears cached hero names.
- `index`: home-page hero line.
- `newday-runonce`: advances construction days.
- Provides hook `statue-broke` (other modules can add to the loss log).

## Database & files
No tables; reads `accounts` names (cached as `lasthero` / `lasthero-<city>`). Helper file `modules/astatue/dohook_village-desc.php`.

## Notes
- The hook function returns immediately when the current user has `see` off, so for such a player their dragon kill does not make them the hero, and if they trigger `newday-runonce` the construction days do not advance that day.
- The hitpoint loss multiplies the percentage by HP without dividing by 100, so breaking the statue always leaves the player at 1 HP.
- `adestroy` is never checked; the statue can always be broken.
- Per-city construction time is incremented in `newday-runonce` and saved, but the capital uses a separate `time` setting.
