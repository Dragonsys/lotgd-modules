# St. Patrick's Day Leprechaun

`classic-lotgd/stpatsday.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Robert - Talisman
**Requires:** None
**Source:** stpatsday0.zip from dragonprime-reborn.ca

## Summary
A short three-step forest quest: meet a leprechaun who lost his pot of gold, find the pot, return it and choose gold or gems as a reward. Intended as a seasonal event.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- Forest special with event chance 100 (it stays in the forest event pool permanently once active).
- Each trigger: 2 in 8 chance the player only glimpses a leprechaun. Otherwise, by stage:
  - stage 0: meets the young leprechaun (stage becomes 1);
  - stage 1: finds the pot of gold (stage 2);
  - stage 2: returns it and chooses Gold or Gems (stage 3);
  - stage 3+: "odd noises", nothing happens.
- Reward: 4 in 6 chance of the chosen reward (gold `minpot`–`maxpot`, or gems); 2 in 6 the leprechaun runs off but drops `rungold` gold and `rungems` gems. News lines are posted.

## Settings
| Setting | Description | Default |
|---|---|---|
| repeat | Number of times to find | 1 |
| minpot | Minimum reward (gold) | 950 |
| maxpot | Maximum reward (gold) | 2900 |
| mingems | Minimum gem reward | 2 |
| maxgems | Maximum gem reward | 5 |
| rungold | Gold paid if Leprechaun runs | 275 |
| rungems | Gems paid if Leprechaun runs | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stage | Stage of quest | 0 |
| done | Number of times completed | 0 |

## Hooks
- Event hook `forest` – chance 100, always.

## Database & files
None.

## Notes
- The gem reward uses `mingems` for both min and max, so it is always `mingems`.
- `stage` is never reset, so `repeat` above 1 has no effect; finished players keep hitting the "odd noises" text at full event weight. Deactivate the module after the season.
- When the leprechaun runs, both news lines use an undefined `$pay`, so they print an empty amount.
