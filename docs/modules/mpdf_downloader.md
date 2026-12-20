# MPDF Content Downloader (Mails/Chats)

`classic-lotgd/mpdf_downloader.php` · **Category:** Administrative · **Version:** 1.1 · **Author:** Oliver Brendel & LotGD Codex
**Requires:** The mPDF library via Composer; a namespaced LotGD core (`Lotgd\…`, Doctrine DBAL), see Notes
**Source:** lotgd-archivist/lotgd_avanae (modules)

## Summary
Lets players download a chat section as a PDF or text file, and download selected mails as a PDF. Useful for roleplay logs, but it needs mPDF and a modernised core, and as written it lets any player download any chat section and any player's mail.

## Resurrection compatibility
**Not planned for conversion.** Any player can download any chat or mail.

## What it does
- **Commentary:** below every comment box a small form "Lines: [100] Format: [PDF/Text] Download". It fetches the last N comments of the section, renders each line with the core commentary renderer, strips HTML and colour codes, and sends `Commentary.txt` or a PDF named `<date>CommentaryDownload.pdf` with header "Chat: <section>".
- **Mail:** adds a "Grab checked as PDF" button to the mail form and the mail archive form (the archive hooks come from a mail archive module). When pressed, the checked message ids are loaded and written one mail per page (subject, from, to, date, body) to `MailDownload.pdf`.
- PDFs get a faint watermark logo (default `modules/mpdf_downloader/images/server-logo.png`, or `header_image`) and a footer with the server URL, server description and page numbers.
- Install prints a note that mPDF must be added with Composer.

## Settings
| Setting | Description | Default |
|---|---|---|
| header_image | Optional logo or watermark image | (empty, uses the bundled logo) |
| site_url | Override site URL in footer | (empty, uses `serverurl`) |

## Player preferences
None.

## Hooks
- `insertcomment` – download form under comment boxes.
- `mailform`, `mailform-archive` – PDF button on the mail forms.
- `header-mail`, `header-mailarchive` – builds and sends the mail PDF when the button was pressed.

## Database & files
Reads `commentary`, `accounts`, `clans`, `mail` and `mailarchive` (if a mail archive module provides it). No tables of its own. Bundled `modules/mpdf_downloader/images/server-logo.png`, which the code loads from that exact path. Uses `datacachepath` (or the system temp dir) as mPDF's temp folder.

## Notes
- **Not stock 1.1.x:** uses `Lotgd\MySQL\Database::getDoctrineConnection()` (Doctrine query builder), `Lotgd\Commentary::renderCommentLine()`, `Lotgd\Output`, and `Mpdf\Mpdf` from Composer.
- **Security (serious):** the mail export loads the POSTed message ids without checking that the mails belong to the current player, so any player can export other players' mail by submitting other ids with `pdf_mail`.
- **Security:** the commentary export takes `section` and `lines` from POST with no access check and no upper limit, so any player can download any section (superuser grotto, clan halls, private rooms) and request very large exports.
- Mail bodies are passed to mPDF as HTML without escaping.
