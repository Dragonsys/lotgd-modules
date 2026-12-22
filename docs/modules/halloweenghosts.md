# Halloween Ghosts by Yvo (timelocked)

`classic-lotgd/halloweenghosts.php` · **Category:** Holidays|Halloween · **Version:** 1.0 · **Author:** Jean Yvo (Pics) & Gyururu (Text) & Oliver Brendel (Dumb face)
**Requires:** datemanager 1.0
**Source:** NB-Core/modules (holidays)

## Summary
A short Halloween forest event, active only between set dates, about the ghosts of a brother and sister who died apart in the "Third Great Ninja War". Meeting both peacefully reunites them; attacking one is a very hard fight. The text is written for the Naruto-themed Shinobi Legends game.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- **When:** forest event, only while the date is between `start` and `end` (default 10-31 to 11-02, checked with datemanager). Event chance is `ghostchance` (default 20), only in `ghostlocation` unless `locall` is on.
- **Encounter** (roll 0–100): about 30% the brother (`malename`, default Oukuma), about 20% the sister (`femalename`, default Chikara), otherwise a fleeting shade whose only option is "Try to bugger off", which shows a spectral Inuzuka ninken (hound) and ends the event.
- With the brother or sister the player can:
  - **Try to flee:** lose a random 1 to gold/50 gold (up to about 2%).
  - **Attack:** fight a ghost at level +5 with 210% of the player's attack, 195% defense and about 151–160% of max HP. Win: no reward at all. Lose: lose `experienceloss`% experience (default 10) and all gold, news line, "Return to the Shades" link. Attacking marks the player for the day, which disables "Approach calmly" for the rest of the day.
  - **Approach calmly:** story text; records that this sibling was met. Once both have been met (in any order, across days), the next calm approach shows the reunion.
- **After the reunion:** further encounters show a "Replay" of the reunion and give a "Sibling Reunion" buff (+10% attack and defense for 15 rounds).
- Pictures (`ghost-older.jpg`, `ghost-younger.jpg`, `hound2.jpg`, `scheme.jpg`, `ghosts-united.jpg`) are only shown if the `addimages` module is active.
- **New day:** resets the daily flags; the met-siblings progress is reset only once the reunion has happened.

## Settings
| Setting | Description | Default |
|---|---|---|
| start | Activation start date (mm-dd) | 10-31 |
| end | Activation end date (mm-dd) | 11-02 |
| ghostchance | Chance to see old ghost (0–100) | 20 |
| ghostlocation | Where does the ghost appear? | capital village |
| locall | OR should he appear everywhere? | 0 |
| experienceloss | Percent of experience lost when killed (1–100) | 10 |
| femalename | Name of the girl | Chikara |
| malename | Name of the dude | Oukuma |

The "Alignment Settings" section only has a note; its four alignment settings are commented out.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seenghost | Seen a Ghost today? | 0 |
| hasattacked | Has a ghost been attacked (today)? | 0 |
| haseverattacked | Has a ghost ever been attacked? | 0 |
| metwho | Bit flags of siblings met peacefully (1 sister, 2 brother) | 0 |

## Hooks
- `newday`: resets `seenghost`, `hasattacked`, and `metwho` after a completed reunion.
- `changesetting`: follows a rename of the capital village.
- Event hook `forest`: date-locked, chance `ghostchance`.

## Database & files
- No tables. Images in `modules/halloweenghosts/images/` (served from that path; no copying needed).
- Includes `modules/alignment/func.php` when the alignment module is active (the file exists in the repo, but no alignment function is ever called).
- Uses `modules/datemanager.php`.

## Notes
- `seenghost` is never set to 1, so the "once a day" limit does not work: the event can recur any number of times per day, and the reunion buff can be collected repeatedly.
- The "visibly angered" text checks `get_module_setting("haseverattacked")` instead of the pref, so it never shows.
- On defeat the player loses experience and gold and is sent to the shades, but the module does not set `alive` to false.
- When `addimages` is active an empty image name would use an undefined variable; `file_exists()` is computed and then ignored.
- The hound text hard-codes "Given it is the year 2023".
