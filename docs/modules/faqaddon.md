# Faq Addon

`classic-lotgd/faqaddon.php` · **Category:** Administrative · **Version:** 1.41 · **Author:** Billie Kennedy
**Requires:** None
**Source:** faqaddon.zip from dragonprime-reborn.ca

## Summary
A database-backed FAQ editor: admins create FAQ topics with questions and answers in the grotto, and they appear in the game's FAQ table of contents. As shipped, the status and question-status actions and the FAQ viewer have no access control and take unescaped input, so anonymous visitors can delete FAQs and run SQL injection. Do not enable without fixing.

## Resurrection compatibility
**Not planned for conversion.** Its FAQ pages have no access control, so anonymous visitors can delete FAQs and inject SQL.

## What it does
- **FAQ contents**: each active topic is listed as a link in the FAQ table of contents; it opens a popup with the topic's active questions (numbered, question in yellow, answer in green). Topics marked admin-only are meant only for players with the `special` pref.
- **Login page**: if `onindex`, adds a "F.A.Q. (newbies start here)" popup link.
- **Faq Editor** (grotto "Module Configurations", for SU_EDIT_USERS): list topics with Edit / Activate / Deactivate / Del; add or edit a topic (topic name, admin-only flag); within a topic add, edit, activate, deactivate and delete questions. New topics and questions start inactive.

## Settings
| Setting | Description | Default |
|---|---|---|
| onindex | Shows up on the Index page? | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| special | Allow viewing of admin-only FAQs | 0 |

## Hooks
- `faq-toc` – topic links.
- `superuser` – Faq Editor link.
- `index` – FAQ link on the login page.

## Database & files
- Creates tables `faqs` (`faqid`, `topic`, `active`, `adminonly`) and `faq_questions` (`questionid`, `faqid`, `question`, `answer`, `active`). Uninstall drops both and deletes `module_objprefs` rows of type `faqs`.

## Notes
- **Security (serious):** the module sets `allowanonymous` and `override_forced_nav`, so any request is accepted, logged in or not.
  - `op=activate|deactivate|delete&faqid=…` runs `faqaddon_status()` (UPDATE/DELETE on `faqs`) *before* the permission check in `faqaddon_list()`, so anyone can toggle or delete FAQ topics.
  - `op=qactivate|qdeactivate|qdelete&questionid=…` (`faqaddon_qstatus()`) has no permission check at all.
  - `faqid` and `questionid` from the URL go into SQL unescaped in these functions and in the public viewer `op=faq&faqid=…`, so an anonymous visitor can inject SQL (e.g. read the accounts table via the viewer, or delete everything with a crafted `faqid`).
- The editor pages check an undeclared pref `faqaddon` before falling back to SU_EDIT_USERS.
- In `faq-toc`, the first admin-only topic hit by a normal player triggers `break`, hiding every topic listed after it.
- Install uses `TYPE=MyISAM` (rejected by MySQL 5.5+, needs `ENGINE=`) and `each()`; saving objprefs also uses `each()` (removed in PHP 8).
- `if ($op = "edit")` / `if ($op = "qedit")` are assignments (always true).
- The FAQ topic is interpolated straight into an `output()` format string, so a `%` in a topic name breaks the line.
