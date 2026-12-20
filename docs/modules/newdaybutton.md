# Newday Button

`classic-lotgd/newdaybutton.php` · **Category:** Lodge · **Version:** 1.1 · **Author:** Inach
**Requires:** None
**Source:** newdaybutton0.zip from dragonprime-reborn.ca

## Summary
A Hunter's Lodge item bought with donation points that adds a "Get Newday" link in the village and the Shades, giving the player instant new days up to a limit.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Lodge perk giving instant new days on demand; core allows one new day per game day. Details: Adds "Get Newday" links to `newday.php` in village/shades (`newdaybutton.php:58,65`). Refused by `resurrection_newday_eligible()` (`lib/newday_daily.php:126-131`, refusal at `:193-199`). (File paths are in the Resurrection v1.1.0 source.)

## What it does
- Lodge: "Buy The Newday Button (N points)" for `cost` points. If the player has enough available points and does not own it, they can confirm; points are added to `donationspent` and `hasbutton` is set.
- Owners see "Get Newday" (a direct link to `newday.php`) in the village and the Shades while `buttonuse` <= `times`.
- Adds a line to the Lodge points description.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Newday button cost (points) | 5000 |
| times | How many newdays the player may get | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasbutton | Player has the newday button | 0 |
| buttonuse | Number of times the button was used | 0 |

## Hooks
- `lodge`: purchase link.
- `pointsdesc`: description line.
- `shades`: Get Newday link.
- `village`: Get Newday link.

## Database & files
None.

## Notes
- The use counter is incremented every time the village or Shades page is shown with the link, not when the link is clicked, so the allowance is used up by ordinary browsing. The `<=` check also allows one more than `times`.
- From the Shades the link revives the player through a new day.
- The purchase link stays in the Lodge after buying (the run page then just says not enough points).
