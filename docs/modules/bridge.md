# Bridge of Death

`classic-lotgd/bridge.php` · **Category:** Forest Specials · **Version:** 20070510 · **Author:** Sixf00t4, Converted by David Brotman
**Requires:** None
**Source:** bridge.zip from dragonprime-reborn.ca

## Summary
A Monty Python and the Holy Grail spoof: the bridgekeeper asks three questions. The third question is random and decides whether the player gains experience, gains charm/gems, loses hitpoints or loses forest fights.

## What it does
- Forest special event (weight 100). The player can "Ask, I Am Not Afraid" or "RUN AWAY!" (no effect).
- Name and quest have one fixed answer each. The third question is random:
  - 40% "Capital of Assyria?": only answer "I Don't know that" – player is launched and loses `ffloss` forest fights (default 2).
  - 40% "Favourite colour?": answer "Blue" – 50/50: launched and lose `hploss`% of current hitpoints (default 50), or "Right. Off you go": +1 charm and a further 50% chance of `gems` gems (default 1).
  - 20% "Air-speed velocity of an unladen swallow?": answer "African or European?" – the keeper is launched; player gains `xpperlv` + level experience (default 75 + level).

## Settings
| Setting | Description | Default |
|---|---|---|
| xpperlv | XP gained for tossing the keeper (plus player level) | 75 |
| hploss | Percentage HP lost on the Blue toss | 50 |
| ffloss | Forest fights lost on the Assyria toss | 2 |
| gems | Gems found on correct answers | 1 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- The HP loss is not rounded, so hitpoints can become fractional. It cannot kill (at most 100% of current HP with the max setting).
- Turns can go negative if the player has fewer than `ffloss` left.
- `bridge_dohook` returns `args` (missing `$`), a fatal error on PHP 8 if it were ever called; the module registers no normal hooks, so it is not.
