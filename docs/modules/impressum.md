# Impressum

`classic-lotgd/impressum.php` · **Category:** Informativ · **Version:** 1.02 · **Author:** Arvex
**Requires:** None
**Source:** impressum.zip from dragonprime-reborn.ca

## Summary
Adds a German-style legal notice ("Impressum") page linked from the login page, showing the server operator's name, address and contact details as required by German law (TDG/MDStV) at the time.

## Resurrection compatibility
**Not planned for conversion.** The game's About page already has a field for the server operator's own text.

## What it does
- **Login page nav** "Impressum" opens a page reachable without logging in (`allowanonymous`).
- The page lists the operator's name and address, optional phone (shown as +49 …), e-mail, optional ICQ number, pseudonym, an optional co-responsible person with address and e-mail, the "responsible for content" line and an optional liability disclaimer.
- Navs back to the login page and, if active, to the `rassenbesch` race list and `rules` modules.
- All labels and output are in German.

## Settings
| Setting | Description | Default |
|---|---|---|
| vorname / nachname | Operator first / last name | empty |
| straße / hausnr | Street / house number | empty |
| plz / wohnort | Postcode / town | empty |
| teleanz | Show phone number | 0 |
| tele | Phone number without leading zero (int) | empty |
| email | Operator e-mail | empty |
| icqanz | Show ICQ number | 1 |
| icq | ICQ number | empty |
| pseu | Operator pseudonym | empty |
| mivorhanden | There is a co-responsible person | 1 |
| mivorname / minachname | Co-responsible first / last name | empty |
| mistraße / mihausnr / miplz / miwohnort | Co-responsible address | empty |
| miemail | Co-responsible e-mail | empty |
| yor | Show a liability disclaimer | 1 |
| haftung | Disclaimer text | German disclaimer about player texts and linked sites |

## Player preferences
None.

## Hooks
- `index` – "Impressum" nav on the login page.

## Database & files
Page code in `modules/arvex/impressum/impressum_run.php`; version history in `modules/impressum/arvex/impressum/Impressum_versionhistory.txt`.

## Notes
- Two setting names contain "ß" (`straße`, `mistraße`); the file must stay in Latin-1 for them to keep matching saved values.
- Because the page is public, everything entered here is visible to anyone.
