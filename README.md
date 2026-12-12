# cragsow.com

Static site for Crag Sow: home/EPK, `/links`, `/contact` (with `send.php`), `/privacy-policy`.

**Every change pushed to `main` goes live on cragsow.com automatically** (GitHub Actions uploads the changed files to `public_html` by FTP). See `DEPLOY.md`.

| File | Page |
|---|---|
| `index.html` | Home / EPK. Gigs list: find `const gigs=[` |
| `links.html` | Link-in-bio page (/links) |
| `contact.html` + `send.php` | Booking form (/contact), mails bookings@cragsow.com |
| `privacy-policy.html` | /privacy-policy |
| `.htaccess` | Clean URLs, https, old WordPress redirects, caching |
| `assets/`, `img/`, `press/` | CSS + fonts, photos, press pack zip |
