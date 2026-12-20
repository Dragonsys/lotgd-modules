# Zombie Outbreak

`classic-lotgd/zombie.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** ShinobiIceSlayer, based on work by Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A zombie infection: infected players get a weakening debuff and the title "Zombie", can pass it on to anyone who beats them in PvP, and can buy a cure from a figure at the gypsy. The forest event that starts the outbreak is installed with chance 0, so an admin must change it to start one.

## What it does
- **Forest event** (installed with weight 0 – never fires unless the admin edits the event chance): an uninfected player is overrun and becomes infected; an already-infected player joins the feeding and gains 10 HP.
- **Infection**: a permanent buff (`buffname`, attack × `atkmod`, defense × `defmod`, also in PvP), the `infected` pref, and the player's title replaced by `title` ("Zombie").
- **PvP**: an uninfected player who wins against an infected player becomes infected.
- **Gypsy**: "Talk to Cloaked Figure". Infected players who have `gold` and `gems` (3000 / 3) can buy the cure, which restores their dragon-kill title, removes the buff and clears the pref.
- **New day**: any infected player is automatically cured, and charged the cure price (see Notes).
- **Dragon kill**: clears the infected flag.

## Settings
| Setting | Description | Default |
|---|---|---|
| buffname | Name of the debuff | `` `TZ`eombie `TI`enfection `` |
| atkmod | Attack modifier of the debuff | 0.9 |
| defmod | Defense modifier of the debuff | 0.9 |
| gold | Gold cost of the cure | 3000 |
| gems | Gem cost of the cure | 3 |
| title | Title given when infected | `` `TZ`eombie `` |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| infected | Is the user infected? | 0 |

## Hooks
- Event hook `forest` – chance 0.
- `gypsy` – cure nav.
- `pvpwin` – spreads the infection to the winner.
- `newday` – calls the cure for infected players.
- `dragonkill` – clears the flag.

## Database & files
None.

## Notes
- **New-day cure charges the player:** `zombie_cure()` always subtracts the gold and gem price, so the automatic cure at new day takes 3000 gold and 3 gems from every infected player and can drive gold and gems negative. The commented-out code shows the original intent was to re-apply the debuff instead.
- Curing (and the new-day cure) resets the title to the standard dragon-kill title, wiping any custom title.
- The cure step does not re-check funds; it relies on the nav only being shown when the player can pay.
- The `gems` setting definition lacks a comma before `int`, and `atkmod`/`defmod` are declared `int` with 0.9 defaults.
- Defines a global function `infect()` that could clash with other modules.
