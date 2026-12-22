# Trick or Treat - Haunted House

`classic-lotgd/trickortreathh.php` · **Category:** Haunted House · **Version:** 1.0 · **Author:** Kalazaar Incorporated, edited and cloned by KainStrider
**Requires:** None declared (reached only from the `hauntedhouse` module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Halloween room inside the Haunted House: the player knocks on a locked door, meets one of nine monsters and gets a random "trick" (bad) or "treat" (good) outcome. Several outcomes are harsh (death, losing all gold) and there is no daily limit.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- Entered from `hauntedhouse` (second floor, "Knock on the Locked Door", `op=knockdoor`). The exit goes back to `hauntedhouse&op=hauntedfloor2`. Each knock is announced in the news.
- One of nine monsters (names from settings `staff1`–`staff9`) appears; then a 50/50 roll decides trick or treat:

| # | Trick | Treat |
|---|---|---|
| 1 | Player dies (turned into a piñata) | Weapon replaced by "The Gift" with damage = `weapon` setting (20), value 0 |
| 2 | All gold lost, drunkenness 50 in `drinks`, attack ×0.5 for 25 rounds | Attack ×1.2 for 25 rounds |
| 3 | All gold lost, attack ×0.5 for 25 rounds | Attack ×1.2 for 25 rounds, but all gold is also lost |
| 4 | Lose `gold` (100) from the bank (or all of it if less); sent to the bank | Nothing (a bag of quicklime) |
| 5 | Mount buff removed | Attack ×1.3 for 25 rounds |
| 6 | Attack ×0.5 for 25 rounds | Attack ×1.5 for 25 rounds |
| 7 | –5 charm, news entry | +10 charm |
| 8 | Attack ×0.5 for 25 rounds | Next 30 forest victories give +`exp` (20) experience each |
| 9 | Armor renamed "They ate It!!", armor value 0 (defense unchanged) | "Protection" buff for 25 rounds (no real effect, see Notes) |

- **Village**: on each village page there is a `villagepercent` (10%) chance of the text "A strange door has appeared in the centre of the village."; the link itself is commented out, so it is decoration only.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagepercent | Percent chance of the door text appearing in the village | 10 |
| staff1 … staff9 | Monster names | Vampire, Zombie, Werewolf, Ghost, Basilisk, Minotaur, Witch, Jason, Freddy Kruegar |
| weapon | Attack of the "The Gift" weapon | 20 |
| gold | Bank gold taken by trick 4 | 100 |
| exp | Experience gain per forest fight for treat 8 | 20 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| experience | Forest victories left with bonus experience | – |

## Hooks
- `village-desc` – random "strange door" text.
- `village` – only adds the gate nav heading (link commented out).
- `battle-victory` – grants the treat-8 experience bonus after forest fights.

## Database & files
None. Writes the `drinks` module's `drunkeness` pref.

## Notes
- No daily limit: a player can knock as often as they like, so the repeatable +10 charm, attack buffs and the 20-damage weapon are farmable (and the deaths/gold losses repeatable).
- The treat-9 buff uses the key `invulnerabile` (typo), so it gives no invulnerability.
- Treat 3 wipes the player's gold, apparently by copy-paste from trick 3.
- Trick 5 uses `$playermount` without declaring it global; it still strips the mount buff.
- The monster names are declared as `int` settings although they are text.
