# Odor

`classic-lotgd/odor.php` · **Category:** PQcomp · **Version:** 1.46 · **Author:** Lonny Luberts, modifications by Lenny LandFloh
**Requires:** None
**Source:** odor.zip from dragonprime-reborn.ca

## Summary
A hygiene system: players get smellier each day and from fights, lose charm while stinky, and must bathe at a village bath house or a forest river. Very smelly players get a title and a combat buff. Part of the text is German.

## Resurrection compatibility
**Not planned for conversion.** A hygiene system where players get smellier every day and must bathe, with part of its text in German. I'm leaving it out along with `usechow`.

## What it does
- **Odor level** (pref `odor`) is shown as a 0-100% bar in Vital Info (20 = 100%).
- Odor rises by `newday` each new day, by 1 after a won fight and by 2 after a lost fight (each with a 1 in 3 chance). Reset to 0 on dragon kill.
- At new day: if odor > 2, charm drops by (odor - 2). Odor 10+ posts a "pretty stinky" news line (only if the undefined `clean` field is under 15), 15-19 "smells really bad", 20+ the player is told they earned the `titlenew` title, gets the title "stinker" and the "Miefpsychose" buff (see Notes).
- **Bath House** in the village market: 5 gold resets odor to 0. Provides a `bathhouse` hook for extra navs.
- **Forest event** (weight 100): 50% chance of falling in mud (+2 odor), otherwise a river where the player can bathe for free (odor 0) or move on.

## Settings
| Setting | Description | Default |
|---|---|---|
| newday | Odor increase on new day | 1 |
| titlenew | Title text (shown in messages) | Schweinebacke |
| roundsleft | Rounds of the stink buff | 200 |
| attackeffect | Attack minus effect in percent | 10 |
| defenseeffect | Defense minus effect in percent | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| odor | Odor level | 0 |

## Hooks
- `charstats`: odor bar.
- `dragonkill`: reset odor.
- `newday`: odor rise, charm loss, news, title and buff.
- `village`: Bath House link.
- `battle-victory`, `battle-defeat`: odor rise.
- Event hook `forest`, chance 100.

## Database & files
None. Prints a credit link to pqcomp.com on the bath house page.

## Notes
- The stink buff is meant as a penalty but computes `atkmod`/`defmod` as `level - percent x level / 100`, i.e. 0.9 x level. At level 1 that is 0.9, but at level 10 it multiplies attack and defense by 9, for 200 rounds, plus a minion. This makes being dirty a large advantage.
- The title applied is always the hard-coded "stinker", not `titlenew`, and it replaces the player's dragon-kill title until something else changes it.
- The "pretty stinky" news checks `$session['user']['clean']`, which is not a core account field.
- Uninstall prints "Installing Odor Module".
