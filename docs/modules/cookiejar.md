# Cookie Jar

`classic-lotgd/cookiejar.php` · **Category:** Made By Night · **Version:** 3.9 · **Author:** Night
**Requires:** None
**Source:** cookiejar0.zip from dragonprime-reborn.ca

## Summary
A village "steal a cookie" jar with 32 equally likely random results, from small boosts to death, a sex change or a free new day. Many results are generous or permanent, and several are buggy.

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** One of 32 jar outcomes (case 32) is a free new day, which core refuses; the rest is fine. Details: cookiejar.php:503-510 links "NEW DAY" to newday.php. Core: lib/newday_daily.php:126-130 `resurrection_newday_eligible()` allows one new day per game day. Drop or replace that outcome when porting. (Core file paths are in the Resurrection v1.1.0 source.)

## What it does
- **Village** (every village, "Fun Player Stuff"): "The Cookie Jar", shown while the player is under the daily, per-DK and lifetime limits.
- **Steal a Cookie** counts one attempt and rolls 1–32:

| Roll | Result |
|---|---|
| 1 | +1–3 turns |
| 2 | +2 max hit points (permanent) |
| 3 | + `hitpointsgained` hit points (see Notes) |
| 4 | + experience equal to 10% of current experience |
| 5 | Title set to "Cookie Monster" |
| 6 | Age +4 days |
| 7 | Sex change |
| 8 | +400–600 gold to the bank |
| 9 | +600–1000 gold |
| 10 / 20 | Weapon / armor renamed (stats unchanged) |
| 11 | +6–10 turns |
| 12, 16 | "Death" (hit points set to 0, nav to the graveyard) |
| 13 | -2 to -7 charm |
| 14 | +2 PvP fights |
| 15 | +5–25 donation points (no check that the player has donated) |
| 17 / 18 | Weapon / armor value reduced by 1/10 |
| 19 | Gems (see Notes) |
| 21 | Hit points multiplied (1x–2x extra, see Notes) |
| 22 | +2–5 grave fights and a news line |
| 23–26 | Attack or defense +1 / -1 (permanent) |
| 27–30 | Weapon damage or armor defense +1 / -1 |
| 31 | +3–12 charm |
| 32 | A nav to `newday.php` (a free full new day) |

- New day resets the daily count; dragon kill resets the per-DK count. The lifetime count is never reset.

## Settings
| Setting | Description | Default |
|---|---|---|
| attempts | Steals allowed per day | 1 |
| totalattempts | Steals allowed per DK | 65 |
| totalattemptsever | Steals allowed ever | 755 |
| expgotten | Experience multiplier | .1 |
| minturnsgotten / maxturnsgotten | Turns gained (small) | 1 / 3 |
| minturnsthatcountasalot / maxturnsthatcountasalot | Turns gained (large) | 6 / 10 |
| pvpfightgain | PvP fights gained | 2 |
| gaingravefightmin / gaingravefightmax | Grave fights gained | 2 / 5 |
| mingoldfromkinkyginderbread / maxgoldfromkinkyginderbread | Bank gold from the gingerbread man | 400 / 600 |
| mingoldyoucanfindinbrownbag / maxgoldyoucanfindinbrownbag | Gold from the brown bag | 600 / 1000 |
| minfindfavor / maxfindfavor | Favor gained (unused) | 10 / 40 |
| mindonationpoints / maxdonationpoints | Donation points gained | 5 / 25 |
| minfindgems / maxfindgems | Gems found (not read, see Notes) | 1 / 4 |
| eatweaponvalue / eatarmorvalue | Weapon / armor devalue divisor | 10 / 10 |
| newwepname / newarmname | New weapon / armor name | Cookie Sword / Cookie Sheild |
| mincharmyoulooseforbeingugly / maxcharmyoulooseforbeingugly | Charm lost | 2 / 7 |
| ageforoatmeal | Days of age added | 4 |
| cookienewtitle | Title given | Cookie Monster |
| yoursosexyigrantyoucharm / yoursosexyigrantyoumorecharm | Charm gained | 3 / 12 |
| "hitpointsgained " | Hit points gained (key has a trailing space) | 35 |
| maxhitpointsgained | Max hit points gained | 2 |
| gainhitpointspermin / gainhitpointspermax | Hit point multiplier range | 1.1 / 1.6 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| attempts | Steals today | 0 |
| totalattempts | Steals this DK (view only) | |
| totalattemptsever | Steals ever (view only) | |

## Hooks
- `village`: jar nav.
- `newday`: resets daily attempts.
- `dragonkill`: resets per-DK attempts.

## Database & files
None.

## Notes
- **Balance:** result 32 links to `newday.php`, giving a full extra new day (turns, hit points, and another cookie attempt). Results 2, 15 and 23–30 make permanent stat or donation-point changes. Review before installing.
- The two "death" results only set hit points to 0; they do not mark the player dead, so the graveyard link does not work as intended.
- Result 3 reads the setting `hitpointsgained` but the setting key is `"hitpointsgained "` (trailing space), so it adds nothing.
- Result 19 reads `mindfindgems` / `maxfindgem`, which do not exist, so it gives 0 gems.
- Result 21 passes the float multipliers to `e_rand`, which works on integers, so hit points gain 1x or 2x their current value, ignoring the maximum.
- Result 22 prints an undefined variable, so the grave fight count shows blank.
- Results 17 and 18 call `output()` with two `%s` and one argument; on PHP 8 this throws an ArgumentCountError and breaks the page.
- The run page does not recheck the attempt limits; it relies on the village nav.
