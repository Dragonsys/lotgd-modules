# Disaster Strikes

`classic-lotgd/disaster.php` · **Category:** General · **Version:** 1.61 · **Author:** CortalUX, edits by DaveS
**Requires:** cities 1.0
**Source:** disaster0.zip from dragonprime-reborn.ca

## Summary
Lets a volcano or tornado strike one of the villages, either started by an admin or at random. While it lasts, the village is replaced by a disaster page where players can spend turns helping to rebuild, and they are paid gold and gems when the disaster ends.

## Resurrection compatibility
**Not planned for conversion.** Only matters with Cities (`cities`), which is not planned because the Villages module replaces it.

## What it does
- **Starting a disaster**
  - Manually: players with the `disasterm` pref (set automatically for the admin who installs the module) get a "Disaster!" nav in the village and in the Grotto. There they pick the town, disaster type, max helping turns per day, gold and gems paid per turn.
  - Automatically (`enablestart`): on each server new day there is a cumulative chance — day 1 is 1 in `rawchance` (default 1000), day 2 is 2 in 1000, and so on — that a random village is hit by a volcano or tornado (50/50). The turns needed to end it are rolled between `minturn` and `maxturn` (100–500). A news line is posted.
- **During the disaster** every visit to the stricken village is redirected to the disaster page, which shows the disaster description with an animated image overlay (lava or tornado pictures), a chat area, and navs for PvP, logging out ("Sleep behind the tent"), fleeing to another random village ("Journey"/"Run"), and a tent/husk where players can sign up to help.
- **Helping**: after signing up, each work action costs 1 forest turn and 1 of the day's work allowance (`worktoday`, default 20 per day). Each action has a `healthChance` (25%) chance to cost 1–`loseMax`% (25%) of current hitpoints if `loseHealth` is on; reaching 0 HP kills the player (10% experience lost).
- PvP attacks in the stricken village get a disaster-themed attack message.
- **Ending**: an admin uses "End the Disaster", or with `enableend` the end page is shown to whoever next runs the module once total turns worked reaches the target. On end, every helper is sent a system mail and paid `gold` × turns worked plus round(`gems` × turns worked) gems (defaults 10 gold and 0.2 gems per turn), and a news line announces the village is restored.
- Other modules can add disaster types via the `disaster-disasters` hook and add content via `disaster-footer`.

## Settings
| Setting | Description | Default |
|---|---|---|
| worktoday | Turns for working during a disaster (1–30) | 20 |
| gold | Gold per turn | 10 |
| gems | Gems per turn | 0.2 |
| loseHealth | Can users lose health? | 1 |
| healthChance | Percent chance to lose health per work action | 25 |
| loseMax | Maximum percentage of HP to lose | 25 |
| location | Which location has the disaster (hidden) | Main village name |
| prog | Is a disaster in progress (hidden) | 0 |
| disa | Which disaster is in progress (hidden) | volcano |
| who | Comma list of helper account ids (hidden) | (empty) |
| enablestart | Enable automatic disaster start | 1 |
| enableend | Enable automatic disaster end | 1 |
| rawchance | 1 in this number chance (cumulative per day) of a disaster each new day | 1000 |
| minturn | Minimum total turns worked needed to end the disaster | 100 |
| maxturn | Maximum total turns worked needed to end the disaster | 500 |
| totalworked | Total turns worked | 0 |
| totalend | Turns needed to end the disaster | 0 |
| disturn | Game days since the last disaster | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| worked | Turns can work today | 20 |
| worked2 | Turns worked (paid at the end) | 0 |
| disasterm | Can make disasters? | 0 |

## Hooks
- `pvpstart` – disaster attack message in the stricken village.
- `newday-runonce` – random disaster start; checks the location still exists.
- `newday` – resets the daily work allowance.
- `header-village` – redirects to the disaster page while a disaster is in progress in that village.
- `village`, `superuser` – "Disaster!" admin nav for `disasterm` users.

## Database & files
- Updates `accounts` gold/gems directly when paying helpers; uses commentary sections named after the village and `disaster-<type>`.
- Images `modules/disaster/lava1-3.png` and `tornado1-3.png` are used by the animation script (it only runs if all three files exist).

## Notes
- The admin page (`op=admin`) has no permission check of its own. With `enableend` on, **any** player who runs the module once `totalworked` ≥ `totalend` gets the admin page with an "End the Disaster" nav, and after a disaster ends both are 0, so any later module visit also shows "Start a Disaster" to a normal player (for example via an old disaster link). Admins should treat this as a real access-control gap.
- The newday-runonce location check uses `set_module_pref("location")` instead of the setting, so a disaster in a removed village is never moved.
- The `newbieisland` exclusion in "Journey" is dead code (`unset($l)` instead of removing the island from the list), so fleeing players can land on the newbie island.
- The admin's "gems" field is not validated; gold below 1 is forced to 1.
- The animation script is old browser-sniffing JavaScript (`document.layers`/`document.all`).
