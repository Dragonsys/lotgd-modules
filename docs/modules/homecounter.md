# Homecounter

`classic-lotgd/homecounter.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** homecounter.zip from dragonprime-reborn.ca

## Summary
Shows a live JavaScript countdown to a configured date and time on the login (index) page, e.g. for an event or server launch.

## What it does
- On the home page it prints the `Text` setting followed by a read-only text box that counts down (updated every 0.2 s in the browser) in years, months, days, hours, minutes and seconds to the configured target date.
- Each unit can be hidden, and the unit words (singular and plural) and the separator word are configurable, so the counter can be localised.
- When the target is reached the box shows `Overtext`, or all zeros if `Overtext` is empty.
- If `Text` is empty nothing is shown.
- The target is evaluated in the visitor's browser time zone, not the server's.

## Settings
| Setting | Description | Default |
|---|---|---|
| year | Year of the event (2005–3000) | 2006 |
| month | Month of the event | 7 |
| day | Day of the event | 14 |
| hour | Hour of the event (1–24) | 18 |
| minute | Minute of the event | 6 |
| second | Second of the event | 24 |
| Text | Text shown before the counter (empty hides the counter) | Judgement day is in |
| Overtext | Text when the time is over (no colours) | YES... JUDGEMENT DAY!!! |
| nameyear / namemonth / nameday / namehour / nameminute / namesecond | Singular unit names | year, month, day, hour, minute, second |
| pnameyear / pnamemonth / pnameday / pnamehour / pnameminute / pnamesecond | Plural unit names | years, months, ... |
| seperator | Word before the last part | and |
| length | Width of the text box | 85 |
| showyear / showmonth / showday / showhour / showminute / showsecond | Show this unit | 1 |

## Player preferences
None.

## Hooks
- `index` – outputs the countdown script and box.

## Database & files
None.

## Notes
- Outputs its own `<body onload>` and `<form>` tags in the middle of the page, which is invalid HTML but works in most browsers.
- Setting values are inserted into the JavaScript unescaped (admin-controlled only); a quote in a unit name breaks the script.
- The German word "und" is hard-coded when minutes equals 1 and in the all-zeros fallback, ignoring `seperator`.
- The hour range is 1–24 rather than 0–23.
