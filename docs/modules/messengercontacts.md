# Messenger Contacts

`classic-lotgd/messengercontacts.php` · **Category:** General · **Version:** 20050909 · **Author:** Sixf00t4
**Requires:** None
**Source:** messengercontacts0.zip from dragonprime-reborn.ca

## Summary
Lets players enter AIM, Yahoo, MSN, ICQ and web page contacts in their preferences and shows them as icons or text in their bio. Most of these messenger services no longer exist.

## Resurrection compatibility
**Not planned for conversion.** AIM, ICQ and MSN links, which are dead services.

## What it does
- Players fill in the five fields under "Messenger Contacts" in their preferences.
- In a player's bio a "Contact Wizardry:" row shows each filled-in contact that the admin enabled, as an icon (`show_images`) or text. With `use_links` on, AIM, ICQ, Yahoo and web icons link to `aim:goim`, the ICQ web search, `ymsgr:sendIM` and `http://<url>` respectively; MSN is never linked.
- Values are stripped of quotes, angle brackets, backslash, `?*&#;`, spaces and (except MSN) `@` before output.
- The header comment describes an optional edit to use ICQ's online-status image instead of the static icon.

## Settings
| Setting | Description | Default |
|---|---|---|
| show_aim | Display AIM in bios? | 1 |
| show_yahoo | Display Yahoo in bios? | 1 |
| show_msn | Display MSN in bios? | 1 |
| show_icq | Display ICQ in bios? | 1 |
| show_web | Display URL in bios? | 1 |
| show_images | Display images for clients? | 1 |
| use_links | Should images link to application launch? | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_aim | AIM screen name | (blank) |
| user_yahoo | Yahoo screen name | (blank) |
| user_msn | MSN address | (blank) |
| user_icq | ICQ number | (blank) |
| user_web | Web page URL (without http://) | (blank) |

## Hooks
- `bioinfo` – renders the contact row.
- `footer-prefs` – registered but not handled.

## Database & files
Icons `aim.gif`, `icq.gif`, `msn.gif`, `web.gif`, `yahoo.gif` in `modules/messengercontacts/`, referenced directly from the module folder. Links to `wwp.icq.com`.

## Notes
- The "Contact Wizardry" label check tests `$web` twice and never `$yahoo`, so a Yahoo-only contact shows without the label.
- If an AIM link was printed, the MSN entry reuses its `$close` and prints a stray `</a>`.
- The sanitising regex makes HTML injection through these prefs unlikely, but the web link still points to any player-chosen host.
