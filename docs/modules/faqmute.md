# Newbie Mute

`classic-lotgd/faqmute.php` · **Category:** Administrative · **Version:** 1.1 · **Author:** Booger
**Requires:** None

## Summary
Stops new players (no dragon kills) from posting chat comments until they have opened the FAQ. Staff can reset the flag to mute a newbie again.

## What it does
- When a player with 0 DKs who has not seen the FAQ tries to post a comment, the post is blocked with "You have to read the FAQ before you can post comments."
- Opening the FAQ (the point after its table of contents) marks the FAQ as seen.
- On a player's bio, staff with SU_EDIT_COMMENTS see "FAQmute player" (under "Mute Player Options") for 0-DK players who have seen the FAQ; it resets their flag so they must read it again.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seenfaq | Has the player seen the FAQ | No |

## Hooks
- `insertcomment` — blocks posts from 0-DK players who have not seen the FAQ.
- `faq-posttoc` — marks the FAQ as seen.
- `bioinfo` — offers and performs the staff reset.

## Database & files
None.

## Notes
- The reset branch (`op=faqmute` on the bio page) has no permission check of its own; it relies on the nav only being offered to staff.
