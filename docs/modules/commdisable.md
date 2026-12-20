# Disable Commentary

`classic-lotgd/commdisable.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** M. Sturman-ShadowLegacy.com, based on Mutemod by Sneakabout
**Requires:** None
**Source:** commdisable.zip from dragonprime-reborn.ca

## Summary
A one-switch "mute everyone" for the whole game: comment moderators can turn off posting in all commentary areas for non-staff players.

## What it does
- **Village**: superusers with Edit Comments get "Disable Commentary" or "Enable Commentary" under a Superuser heading.
- While disabled, every comment form is replaced for players without any superuser flag by the `msg` text. Any superuser (any flag) can still post.

## Settings
| Setting | Description | Default |
|---|---|---|
| msg | Message shown when commentary is disabled | Commentary has been temperarily disabled |
| comm | Is commentary disabled? (internal) | 0 |

## Player preferences
None.

## Hooks
- `insertcomment`: mutes non-superusers while disabled.
- `village`: toggle nav for comment moderators.

## Database & files
None.

## Notes
- `run` does not check superuser flags; it relies on the nav only being offered to moderators.
- Only posting is blocked; existing comments stay visible.
