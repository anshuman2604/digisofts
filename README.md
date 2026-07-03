# Digisoft Services — TallyPrime Partner Website

The official website of **Digisoft Services**, a Certified TallyPrime Partner & Cloud Service Provider based in Noida, India. It is a PHP-based marketing and lead‑generation platform with an AI sales assistant, automated Google‑review curation, live TallyPrime release tracking, and no‑code admin panels for the whole team.

**Live site:** https://digisofts.com

---

## ✨ Features

### 1. Marketing Website
A fast, SEO‑optimized, fully responsive website built with Tailwind CSS and Alpine.js.
- **Product pages** — TallyPrime Silver / Gold / Server, TSS renewals, SharePro back‑office, and Tally‑on‑Cloud / DigiCloud hosting (city‑targeted landing pages).
- **Service pages** — implementation, installation, migration, training, AMC, GST solutions, custom API integration, e‑commerce & Excel imports, invoice customization, data sync, and support.
- **Industry solutions** — accounting firms, manufacturing, distribution, retail, trading, SME, and multi‑location businesses.
- **Info pages** — About, Contact, FAQ, Updates, Privacy Policy, Terms, SLA, and Acceptable Use.
- Structured data (LocalBusiness schema), Open Graph tags, LCP image preloading, and deferred scripts for strong Core Web Vitals.

### 2. AI Sales Chatbot 🤖
A Groq‑powered (`llama-3.1-8b-instant`) assistant that acts as a friendly sales consultant, not just a Q&A bot.
- **RAG knowledge base** — answers only from a curated knowledge file, so it never invents prices or specs.
- **Smart intent router** — a lightweight LLM pass selects only the relevant knowledge (products / services / sales) to keep responses fast and cheap.
- **Lead capture** — naturally collects the visitor's name and phone during the conversation.
- **Lead scoring** — on exit, the conversation is analyzed and scored (Hot / Warm / Cold) and pushed to Google Sheets via an Apps Script webhook.
- **Shared‑hosting friendly** — works with cURL, Windows `curl.exe`, or PHP stream wrappers, with a browser fallback for restricted local environments.

### 3. AI‑Curated Google Reviews ⭐
Automatically keeps the homepage testimonials fresh.
- Pulls the latest Google Maps reviews via **SerpApi**.
- Uses **Groq AI** to select the best 4–5★ reviews, polish grammar, and remove individual employee names for privacy.
- Caches results for 24 hours; falls back to curated reviews if the fetch fails.
- Can be locked so manually edited testimonials are never overwritten.

### 4. Live TallyPrime Release Tracker 📦
The Updates page scrapes `help.tallysolutions.com` to always show the latest TallyPrime release notes (features, images, version) with a 24‑hour cache — no manual updates needed.

### 5. Admin Lead Console 🔐
A secure dashboard (`/admin`) to manage every lead captured from the site.
- Search, filter, and update lead status (New → Contacted → Closed).
- Live stats, delete records, CSRF‑protected actions.

### 6. No‑Code Settings Panel ⚙️
A non‑technical dashboard (`/settings`) that lets staff update the whole site without touching code:
- Contact details, address & map coordinates, social links.
- Company profile, ratings, and partner links.
- **Pricing & licensing** — updates prices site‑wide *and* in the chatbot's knowledge base at once.
- API credentials (SerpApi key, Google Apps Script URL).
- Homepage testimonials editor.
- One‑click cache flushing for reviews and release notes.

### 7. Centralized Configuration
All editable content lives in simple JSON files under `variables/`, loaded through `includes/config.php`. Change once, and it reflects across every page.

### 8. 🔒 Secure Secrets Management
Every API key and admin password is kept out of the source code:
- All secrets live in a **single** git‑ignored file: `variables/secrets.php` (kept in a writable folder so the panels can update it).
- Code reads keys through a small helper (`includes/secrets_store.php`), with optional server environment‑variable overrides.
- **Passwords are never stored in plain text** — only salted bcrypt hashes.
- Both panels include a **Change Password** feature that requires the current password.
- CSRF tokens, HTTP‑only / same‑site session cookies, and session regeneration on login.

### 9. Clean URL Routing
`url_router.php` powers extension‑less URLs (e.g. `/about-us` → `about-us.php`) via IIS, with a styled custom 404 page.

---

## 🧱 Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8+ (no framework, shared‑hosting friendly) |
| Styling | Tailwind CSS 3 |
| Interactivity | Alpine.js |
| AI | Groq API — `llama-3.1-8b-instant` |
| Reviews data | SerpApi (Google Maps Reviews) |
| Lead storage | Google Sheets via Apps Script webhook |
| Hosting | IIS / Windows (also runs on Apache/Linux) |

---

## 📁 Project Structure

```
├── index.php                  # Homepage
├── products/                  # Product landing pages
├── services/tally-prime/      # Service pages
├── solutions/                 # Industry solution pages
├── chatbot-ai/                # AI chatbot backend (chat_api, save_lead, knowledge base)
├── admin/                     # Lead Console (login-protected)
├── settings/                  # No-code Variables/Settings panel (login-protected)
├── includes/                  # Shared PHP: config, header, footer, secrets_store,
│                              #   review_fetcher, tally-scraper
├── variables/                 # JSON config (pricing, contact, reviews…) + secrets.php
├── forms/                     # Contact form handler + leads storage
├── assets/                    # CSS, JS, images
├── src/                       # Tailwind source (input.css)
└── url_router.php             # Clean-URL router
```

---

## 🚀 Setup

### Requirements
- PHP 8.0+ (with `curl` recommended)
- Node.js (only to build the Tailwind CSS)

### 1. Configure secrets
The real secrets file is **not** in this repo. Create it from the template:

```bash
cp variables/secrets.example.php variables/secrets.php
```

Then edit `variables/secrets.php` and fill in your values:

```php
return array (
  'groq_api_key'           => 'YOUR_GROQ_API_KEY',
  'serpapi_key'            => 'YOUR_SERPAPI_KEY',   // optional (reviews)
  'google_apps_script_url' => 'YOUR_APPS_SCRIPT_URL', // optional (lead capture)
  'admin_password_hash'    => '',  // set via the Admin panel's Change Password
  'settings_password_hash' => '',  // set via the Settings panel's Change Password
);
```

Generate a password hash any time with:
```bash
php -r "echo password_hash('your-new-password', PASSWORD_DEFAULT);"
```
> On the host you may instead set the environment variable `GROQ_API_KEY`, which overrides the file.

### 2. Build the CSS
```bash
npm install
npm run build      # or: npm run watch  (during development)
```

### 3. Folder permissions
Make sure `variables/` and `forms/` are **writable** by the web server — the panels save API keys, password changes, pricing, and captured leads there.

### 4. Serve it
Point your web server's document root at the project folder. On IIS, `web.config` already wires up clean‑URL routing.

---

## 🔑 Admin Access
- **Lead Console:** `/admin`
- **Settings Panel:** `/settings`

Set your passwords from each panel's **Change Password** button. Passwords are stored only as bcrypt hashes in `variables/secrets.php`.

---

## 🔐 Security Notes
- `variables/secrets.php`, the `data/` folder, customer leads, and generated caches are excluded via `.gitignore` and never committed.
- If any key was ever committed in the past, rotate it. This repo ships with all live keys removed from source.

---

## 📄 License
Proprietary — © Digisoft Services. All rights reserved.
