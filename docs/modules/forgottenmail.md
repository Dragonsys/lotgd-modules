# Forgotten Password Recovery by Mail Input

`modules/forgottenmail.php` · **Category:** Administrative · **Version:** 1.3 · **Author:** SexyCook
**Requires:** None
**Source:** forgottenmail.zip from dragonprime-reborn.ca

## Summary
Lets a logged-out user request the forgotten-password email by entering their email address instead of their character name. It has a pre-login SQL injection hole (see notes) and should not be enabled as is.

## What it does
- On the login page it replaces the core "Forgotten Password" link with a "Forgotten Password" section: "Enter Name" (the core form) and "Enter Mail" (this module).
- "Enter Mail" shows a form for an email address. If an account with that exact address exists, the module creates an `emailvalidation` code if the account has none, and mails the core validation link (`create.php?op=val&id=...`) with which the user can log in and change the password. The mail mentions the requester's IP.
- Otherwise it says the email was not found.

## Settings
None.

## Player preferences
None.

## Hooks
- `index`: replaces the forgotten-password nav on the login page.

## Database & files
Reads and updates `accounts` (`emailaddress`, `emailvalidation`). Sends mail with PHP `mail()` from the `gameadminemail` setting.

## Notes
- **Security:** the module sets `allowanonymous`, and the posted email (`charname`) is put into SQL unescaped (`WHERE emailaddress='$charname'`). Anyone who is not logged in can inject SQL on PHP 5.4+ (no magic quotes).
- The "could not locate a character with that email" answer lets anyone test which email addresses have accounts, and there is no rate limit on sending reset mails.
- The validation code is written to every account sharing that email address, but the mail names only the first one found.
