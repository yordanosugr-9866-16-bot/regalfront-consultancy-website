# REGALFRONT Consultancy PLC — Website

Live site: [regalefrontconsultancyplc.et](https://regalefrontconsultancyplc.et)

The public website for REGALFRONT Consultancy PLC, an Ethiopian consultancy firm
based in Addis Ababa specializing in resource mobilization, grant proposal
development, and organizational capacity building for NGOs, INGOs, UN agencies,
and government institutions.

## What this project includes

- **Frontend** — a single-page, responsive marketing site (hero, services,
  sectors, impact, opportunities, and a contact form) built with HTML,
  Tailwind CSS, and vanilla JavaScript.
- **Backend** — a lightweight PHP API that:
  - Validates and saves contact-form submissions to a MySQL database
  - Sends an email notification for each new inquiry via SMTP (PHPMailer)
  - Serves a simple password-protected staff view to review submissions
- **Analytics & SEO** — Google Tag Manager and Google Analytics 4 wired in,
  with a custom event fired on real (successful) form submissions so
  inquiries are tracked as conversions, not just page views. Verified in
  Google Search Console with a submitted sitemap.

## Tech stack

| Layer      | Tools |
|------------|-------|
| Frontend   | HTML5, Tailwind CSS (CDN), vanilla JS |
| Backend    | PHP, MySQL (mysqli), PHPMailer |
| Hosting    | Ethio Telecom shared hosting (Plesk) |
| Analytics  | Google Tag Manager, Google Analytics 4, Google Search Console |

## Project structure

```
├── index.html              # The entire frontend — all sections + form logic
├── api/
│   ├── config.sample.php   # Template — copy to config.php and fill in real values
│   ├── submit.php          # Handles contact form submissions (validates, saves, emails)
│   ├── list.php            # Staff-only endpoint to view submissions
│   ├── mail.php            # Email notification logic (PHPMailer/SMTP)
│   ├── lib/PHPMailer/       # PHPMailer library
│   └── .htaccess
├── sitemap.xml / robots.txt
└── favicons, og-image, company profile PDF
```

## Running this locally

The frontend is a single static HTML file — no build step required.

```bash
# from the project folder
npx serve
# or
python -m http.server 8080
```

The contact form needs a real PHP + MySQL environment to actually save/send
data (it won't function against a static file server like the one above).
To set that up:

1. Copy `api/config.sample.php` → `api/config.php` and fill in your database
   and SMTP credentials
2. Create a `submissions` table (see the `CREATE TABLE` statement referenced
   in `api/submit.php`)
3. Serve the whole folder through a PHP-capable server (e.g. `php -S
   localhost:8000`, or any Apache/Nginx + PHP setup)

## Notes

`api/config.php` is intentionally excluded from this repository (see
`.gitignore`) since it holds real credentials in the deployed version. Only
`config.sample.php`, a template with placeholder values, is included here.
