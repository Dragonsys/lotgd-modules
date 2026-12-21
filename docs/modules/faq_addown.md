# FAQ - Add Your Own

`classic-lotgd/faq_addown.php` · **Category:** FAQ · **Version:** 0.0.2 · **Author:** MarcTheSlayer, written for Sara
**Requires:** None
**Source:** faq_addown_v0.0.2.zip from dragonprime-reborn.ca

## Summary
Lets the admin add a custom FAQ section and a "Site Rules" page by typing text into the module settings, without editing any files.

## Resurrection compatibility
**Not planned for conversion.** It only adds a custom FAQ section and a rules page from text typed into its settings.

## What it does
- **FAQ**: adds a link (text from `title`) to the FAQ table of contents; it opens a popup showing the `qanda` text with "Return to Contents" links.
- **Rules**: if `index` is on, adds a "Site Rules" link (text `title2`) under "Game Functions" on the login page; the page shows the `randg` text with a "Return to Homepage" link.
- Line breaks in the textareas become new lines; colour codes are allowed. Both pages are viewable without logging in.

## Settings
| Setting | Description | Default |
|---|---|---|
| title | Link text to this FAQ | Frequently Asked Questions that Sara knows the Answers to |
| qanda | Your questions and answers | three example Q&As |
| index | Link to rules on homepage? | 1 |
| title2 | Link text for the homepage link | Site Rules |
| randg | Your rules and guidelines | three example rules |

## Player preferences
None.

## Hooks
- `index` – Site Rules link on the login page.
- `faq-toc` – FAQ contents link.

## Database & files
None.

## Notes
- Sets `allowanonymous` and `override_forced_nav` so the pages work from the login page and the FAQ popup; it only displays admin-entered settings (through the normal colour-code output, so HTML is escaped), so this is not a risk.
- The default `title` mentions "Sara"; change it after installing.
