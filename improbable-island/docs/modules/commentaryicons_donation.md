# Commentary Icons: Donation

`improbable-island/modules/commentaryicons_donation.php` · **Category:** Commentary Icons · **Version:** 2010-06-02 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Shows a "Site Supporter" icon on comments by players who have donated, in three tiers.

## What it does
- When a player posts, their total `donation` points decide the icon:
  - 100 or more: "Site Supporter" (`donator1.png`)
  - 1000 or more: "Special Site Supporter" (`donator2.png`)
  - 2000 or more: "Extra-Awesome Site Supporter" (`donator3.png`)
- Players can hide their own icon (`user_showmydonation`) or stop seeing other people's (`user_showdonations`).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showmydonation | Show my Site Supporter icon in commentary areas | 1 |
| user_showdonations | Show other people's Site Supporter icons in commentary areas | 1 |

## Hooks
- `postcomment` (priority 20) – adds the donator icon.
- `commentbuffer` – removes it for viewers who turned it off.

## Database & files
- Expects icons at `images/icons/donator/donator1.png`–`donator3.png`. Copies of these images are in `modules/commentaryinfo/` (`donator1.png`–`donator3.png`) and could be copied there.

## Notes
- Needs Improbable Island's commentary rewrite (`postcomment` with `$args['info']`, `commentbuffer`); stock 1.1.x has neither.
- The tier is stored when the comment is posted, so old comments keep the tier the player had at the time.
