# Sectioned Chats

`classic-lotgd/sectionedchats.php` · **Category:** Commentary · **Version:** 1.0 · **Author:** Aeolus, with additional code by Xpert, added clan support (+nb)
**Requires:** None (needs core changes, see Notes)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Splits the village, superuser grotto and clan chats into two tabs each: a roleplay chat and an out-of-character (OOC) chat. A tab turns blue when it has unread posts.

## What it does
- Above the chat, shows two links: **Roleplay / OOC** in villages, **Clan Roleplay / OOC** in clan halls, **Business / General** in the grotto. The active one is marked "(Active)" and red; the other is blue if it has comments newer than the player's last visit to it.
- Choosing the second tab switches the chat section to `<section>-ooc`. The player's choice and last-read times are remembered per area.
- **Moderation page**: adds an "OOC" section for each village section, the main village and the grotto so moderators can see them.
- Clears the commentary data cache for the section on every view.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| chat_v | Which chat the user has selected in the village | chat1 (RP Chat) |
| chat_s | Which chat the user has selected in the superuser grotto | chat1 (Business Chat) |
| chat_c | Which chat the user has selected in clans | chat1 (RP Chat) |
| chat_t_v | Read times for village chats | 2005-01-01 01:00:00#2005-01-01 01:00:00 |
| chat_t_s | Read times for superuser chats | same |
| chat_t_c | Read times for clan chats (label wrongly says superuser) | same |

## Hooks
- `moderate` (priority 100) – adds the OOC sections to the moderation list.
- `village`, `superusertop`, `clan-commentary` – tab links and section switch.

## Database & files
Reads `commentary` to count unread posts. No tables of its own.

## Notes
- The tab works by changing `$args['section']` in the hook. Stock 1.1.x `village.php` ignores the return value of the `village` hook, so the village switch only works with Shinobi Legends' (+nb) core changes; `clan-commentary` is also a +nb hook.
- `invalidatedatacache("comments-or11")` is a server-specific leftover.
- Special case renames `village-cityamwayr` to `village-cityam` for the OOC section.
- The `chat` value comes from the tab links and is saved to the pref unchecked; forced navigation limits it to the two offered values.
