# Needy Beggar

`classic-lotgd/beggar.php` · **Category:** Village Specials · **Version:** 1.4 · **Author:** Eth
**Requires:** None (uses alignment if active)
**Source:** beggar.zip from dragonprime-reborn.ca

## Summary
A village event with an old beggar who asks for a coin. Giving gold, a gem or all your gold gives small charm or gem results and, with the alignment module, alignment changes.

## What it does
- Village event, chance `beggarchance` (default 20), once per day, in `beggarloc` only or everywhere if `locall` is on.
- Options:
  - **Give Coin** (needs 1 gold): −1 gold. 3/7 nothing, 2/7 a worthless rock, 2/7 the "glass" he gives you is a gem (+1 gem).
  - **Give Gem**: −1 gem, +2 charm, news line; three humorous outcomes.
  - **Give All Gold** (needs at least 1000 gold): all gold is lost, +3 charm, news line.
  - **Decline**: nothing.
- With alignment active: +`gavebeggargold`, +`gavebeggargem`, +`gavebeggarallgold`, or −`gavebeggarnothing` alignment.
- Follows village renames.

## Settings
| Setting | Description | Default |
|---|---|---|
| beggarchance | Chance to see the beggar | 20 |
| beggarloc | Where the beggar appears | game's main village name |
| locall | Appear in every village instead | 0 |
| gavebeggargold | Alignment gained for giving gold | 1 |
| gavebeggargem | Alignment gained for giving a gem | 2 |
| gavebeggarallgold | Alignment gained for giving all gold | 3 |
| gavebeggarnothing | Alignment lost for giving nothing | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seenbeggar | Seen beggar today | 0 |

## Hooks
- `newday`: resets `seenbeggar`.
- `changesetting`: follows village renames.
- Event hook `village` – `beggarchance` unless seen today or in the wrong village.

## Database & files
Loads `modules/alignment/func.php` when alignment is active.

## Notes
- `case village:` uses a bare constant; this is a fatal error on PHP 8.
- `seenbeggar` is only set when the player gives something, so declining lets the beggar appear again the same day.
- One gem outcome prints "missy"/"sonny" where the partner pronoun ("he'll"/"she'll") was meant.
