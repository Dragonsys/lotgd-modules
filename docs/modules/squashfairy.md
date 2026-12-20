# Squash a Fairy

`classic-lotgd/squashfairy.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Eth
**Requires:** None
**Source:** squashfairy.zip from dragonprime-reborn.ca

## Summary
A small comic forest event: the player sits or steps on a fairy. Mostly flavour text and a news line; sometimes the fairy steals a gem. Once per day.

## What it does
- Forest event with chance `fairychance` (default 50), unless already triggered today.
- One of six intros (sitting under a tree, stepping on something...) leads to **Stand Up** or **Lift Boot**.
- The outcome is one of five random texts: the fairy is dead, unconscious, or angry. In one outcome of each branch (1 in 5) an angry fairy steals 1 gem if the player has any.
- Every outcome posts "`<player>` accidentally squashed a fairy in the forest!" to the news.
- The flag resets at new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| fairychance | Chance of encountering the fairy | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| squashedfairy | Squashed a fairy today | 0 |

## Hooks
- Event hook `forest` – chance `fairychance`, 0 if already done today.
- `newday` – resets the flag.

## Database & files
None.

## Notes
- `case forest:` uses a bare constant name instead of a string; on PHP 8 this is a fatal "undefined constant" error (older PHP treated it as the string with a notice).
