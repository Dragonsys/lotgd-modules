# Newbie FAQ (Rules Reminder that was)

`improbable-island/modules/newbfaq.php` · **Category:** Improbable · **Version:** 2011-01-31 · **Author:** Dan Hall, revised by Sylvia Li with input from other mods
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Improbable Island's new-player guide: players cannot chat until they have read a short "getting started" page with the four site rules, every village gets a FAQ link, and moderators can send a player a forced rules reminder. The text is entirely about Improbable Island, and the chat block relies on a `commentary_talkform` hook from II's commentary code; the FAQ and reminder parts would work on stock core with rewritten text.

## What it does
- **Chat gate** (`commentary_talkform`): until `seenrules` is set, the chat box is replaced with "Click here to join in the chinwagging!", linking to the getting-started page.
- **Getting started** (`op=start`): the four rules ("Don't be a dick", "Don't take it seriously", "No alts", "No kids"), a note about the MotD and FAQ, then sets `seenrules`. Links to the detailed rules and FAQ.
- **Village**: an **Info > Frequently Asked Questions** nav, and the core `petition.php?op=faq` nav is blocked.
- **FAQ** (`op=faq`): Improbable Island answers (armour, emotes and colours, Raven Inn, the outpost wall, stamina uses, travel, food, cigarettes, Improbability Drive, races, playing cards/rail passes, badnavs, names, where to ask) and a link to the external "Wiki of Lies".
- **Detailed rules** (`op=rules`).
- **Rules reminder**: on a player's bio, moderators with `SU_EDIT_COMMENTS` see **Send rules reminder**. A player with `reminduser` set is redirected from the village to a "Mister Niploff" reminder page with the full rules, which clears the flag.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seenrules | User has read the rules | 0 |
| reminduser | User needs a reminder | 0 |
| modnotice | Message shown by a moderator on the introduction page | (empty) |

## Hooks
- `commentary_talkform` – blocks chatting until the rules are read (II commentary hook; no stock module in this repo collection uses it).
- `village` – FAQ nav or forced reminder redirect.
- `biostat` – moderator "Send rules reminder" nav.

## Database & files
No tables. External link `http://enquirer.improbableisland.com/dokuwiki/doku.php`.

## Notes
- **Bug:** "Send rules reminder" sets `reminduser` on the moderator's own account (no user id is passed to `set_module_pref`), so the target player never gets the reminder and the moderator does instead.
- `modnotice` is declared but never used.
- The `biostat` case is missing its `break` (harmless, it is the last case).
