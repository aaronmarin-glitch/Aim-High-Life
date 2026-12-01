# Aim High Life — private review MVP

PHP 8.2+; no database or build step required for review. This is a staging prototype, not an approved production release.

## Local review
`AHL_REVIEW_PASSWORD='choose-a-long-unique-password' php -S 127.0.0.1:8080 -t public`
Open http://127.0.0.1:8080, username `review`, password chosen above. Use HTTPS for remote access. Never commit passwords.

## GitHub
Create a PRIVATE repository, upload this directory's contents (including .gitignore), or use:
```
git init -b main
git add .
git commit -m "Private Aim High Life review prototype"
git remote add origin https://github.com/YOUR-ACCOUNT/YOUR-REPOSITORY.git
git push -u origin main
```
## GoDaddy staging
1. Confirm PHP hosting with cPanel or equivalent, PHP 8.2+, and separate document root support. Websites + Marketing cannot run this code. Do not change the existing site's domain assignment, DNS apex, or mail records.
2. Back up current website independently. Create staging.aimhighlife.org with a separate document root pointing ONLY to this project's public directory. Keep private and vendor outside the document root. If hosting cannot do this, stop and ask GoDaddy support for an isolated hosting account or root configuration.
3. Upload repository via SFTP or cPanel file manager. Configure AHL_REVIEW_PASSWORD in server environment (or edit private/config.php on server only, never commit secret). Enable HTTPS and cPanel Directory Privacy on staging root, including static assets. PHP Basic Auth is an additional page-level gate; verify PHP receives credentials or configure server accordingly. Keep staging=true. Do not share until unauthenticated requests to pages and static files are denied and HTTPS works.
4. Verify all five pages, mobile menu, filters, project details, and contact validation. Staging never sends email or stores submitted fields. robots.txt and X-Robots-Tag block indexing; they do not replace authentication.
5. Share URL and credentials separately with Aaron and Brooke. Do not publish or switch production.

## Content maintenance
Edit private/projects.json for project names, summaries, statuses and details. Allowed editorial statuses: Under Development, Seeking Funding, Funding Secured, In Implementation, Completed, Impact Report Available. Initial status is Proposed — Under Development. No browser admin yet. Edit private/documents.json only after approval; place approved PDF files in public/documents (never upload unapproved PDFs there). No photos or logo supplied: neutral placeholders and text brand are intentional. Add licensed photos and local licensed Manrope/Inter fonts before final review; CSS currently falls back to system fonts.

## Before production (not implemented or verified)
Obtain full content approval, original logo, approved Brooke photo/message, licensed photography, verified IRS/legal documents, approved privacy policies. Expand condensed copy to exact approved email copy. Implement bilingual content and selector, browser CMS if needed, structured data, production sitemap and canonical URLs, social preview images, analytics consent, donor integration and impact reporting. Add server-side abuse controls beyond session throttling, secure session cookies, production privacy notices, accessibility audit and backups/rollback. No payment code is active. For mail, run composer install on trusted deployment environment and configure authenticated SMTP variables in private/config.php; verify provider compatibility, including OAuth if required. Test delivery and consent with approved recipients before enabling mail. Keep staging enabled until explicit approval; production migration is a separate operation. Do not simply toggle staging off: robots.txt and other production requirements must be addressed first.
