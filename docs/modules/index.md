# Mod Hack

`classic-lotgd/index.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Chris Vorndran; idea: Robert
**Requires:** None
**Source:** index.zip from dragonprime-reborn.ca

## Summary
A trap placed as `modules/index.php`: anyone browsing the `/modules/` folder URL is shown a warning and their IP is logged. Mega-users can view the log from the Grotto.

## Resurrection compatibility
**Not planned for conversion.** A decoy file with an SQL injection.

## What it does
- When the file is requested directly with the URI exactly `/modules/`, it connects to the database using `../dbconnect.php`, records the visitor's IP and time in the `modhack` table and prints "What do you think you are doing in here?".
- **Superuser Grotto** (mega-users only): "/modules/ Trespass" nav lists all logged dates and IPs, newest first.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser` – log viewer nav for SU_MEGAUSER.

## Database & files
Creates table `modhack` (hackid, ipadd, dateof) via synctable; dropped on uninstall.

## Notes
- **SQL injection (anonymous):** the logged IP comes from `getip()`, which prefers the client-supplied `X-Forwarded-For` / `Client-IP` headers, and is inserted into SQL unescaped. Anyone requesting `/modules/` can inject SQL.
- Only triggers when the game is installed at the web root (URI exactly `/modules/`).
- Uses `mysql_connect`/`mysql_query` (removed in PHP 7), so the trap itself fails on modern PHP.
- Declares a global function `getip()`, which can clash with other code of the same name. The trap code at the bottom also sits at file level, so it is evaluated whenever the module file is loaded (harmless because of the URI check).
