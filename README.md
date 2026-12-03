# Boldroom

Manila is where Boldroom put Purchase Order Education. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Boldroom](docs/screenshots/dashboard.svg)

Purchase Order Education is the education desk Boldroom runs in Manila, Philippines. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PHP. Tax is seeded as VAT at 12%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Boldroom
- Admin at `/admin` with a dashboard that counts every book in PHP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BOLD-0366`
- Three roles: owner, lead, and floor
- Sample rows that name Boldroom and are not the rows of another app
- Chat on the public site
- Philippines profile: PHP, VAT 12%, timezone Asia/Manila, locale en_PH, address 466 Ayala Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Boldroom uses Purchase Order Education to keep the day's work in Manila: the main record, the people who pay, the money in PHP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BOLD-0366`

This copy is seeded for Philippines (PHP, VAT 12%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Boldroom only.

## Books

### Purchase Order Education

Table `b0366_record`.

- **Purchase order number** (`po_number`, string)
- **Vendor** (`vendor_name`, string)
- **Lines** (`line_count`, int)
- **Received quantity** (`received_qty`, int)
- **Opened** (`opened_on`, date)
- **Channel** (`channel_name`, string)

Sample rows already loaded:

- Purchase Order Education record 1 · Hana Suzuki Boldroom · Boldroom · 2194.00
- Purchase Order Education record 2 · Kenji Sato Boldroom · Boldroom · 2218.00
- Purchase Order Education record 3 · Mei Suzuki Boldroom · Boldroom · 2242.00
- Purchase Order Education record 4 · Sora Sato Boldroom · Boldroom · 2266.00

### Accounts · Purchase Order Education

Table `b0366_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Enrolled** (`enrolled_on`, date)
- **Balance** (`balance_due`, decimal)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Purchase Order Education party 1 · Minh Suzuki Boldroom · Boldroom · 2205.00
- Purchase Order Education party 2 · Aya Sato Boldroom · Boldroom · 2229.00
- Purchase Order Education party 3 · Wei Suzuki Boldroom · Boldroom · 2253.00
- Purchase Order Education party 4 · Haruto Sato Boldroom · Boldroom · 2277.00

### Money · Boldroom

Table `b0366_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)

Sample rows already loaded:

- Purchase Order Education cash 1 · Linh Suzuki Boldroom · Boldroom · 2216.00
- Purchase Order Education cash 2 · Jiwoo Sato Boldroom · Boldroom · 2240.00
- Purchase Order Education cash 3 · An Suzuki Boldroom · Boldroom · 2264.00
- Purchase Order Education cash 4 · Riku Sato Boldroom · Boldroom · 2288.00

### Crew · Manila

Table `b0366_crew`.

- **Phone** (`phone_no`, string)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Purchase Order Education crew 1 · Hana Suzuki Boldroom · Boldroom · 2227.00
- Purchase Order Education crew 2 · Kenji Sato Boldroom · Boldroom · 2251.00
- Purchase Order Education crew 3 · Mei Suzuki Boldroom · Boldroom · 2275.00
- Purchase Order Education crew 4 · Sora Sato Boldroom · Boldroom · 2299.00

### Suppliers · Purchase Order Education

Table `b0366_supply`.

- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)

Sample rows already loaded:

- Purchase Order Education supply 1 · Minh Suzuki Boldroom · Boldroom · 2238.00
- Purchase Order Education supply 2 · Aya Sato Boldroom · Boldroom · 2262.00
- Purchase Order Education supply 3 · Wei Suzuki Boldroom · Boldroom · 2286.00
- Purchase Order Education supply 4 · Haruto Sato Boldroom · Boldroom · 2310.00

### Diary · Boldroom

Table `b0366_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Purchase Order Education diary 1 · Linh Suzuki Boldroom · Boldroom · 2249.00
- Purchase Order Education diary 2 · Jiwoo Sato Boldroom · Boldroom · 2273.00
- Purchase Order Education diary 3 · An Suzuki Boldroom · Boldroom · 2297.00
- Purchase Order Education diary 4 · Riku Sato Boldroom · Boldroom · 2321.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Boldroom Owner | admin@example.com | password | Every book, settings, and users |
| Hana Suzuki Boldroom | manager@purchase-order-education.test | password | Money, crew, and suppliers |
| Kenji Sato Boldroom | staff@purchase-order-education.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Purchase Order Education**. The first sample already there is “Purchase Order Education record 1 · Hana Suzuki Boldroom · Boldroom”.
3. The lead checks **Money · Boldroom** and marks what was paid.
4. Crew changes go on **Crew · Manila**. Supplier changes go on **Suppliers · Purchase Order Education**.
5. The day closes with a line on **Diary · Boldroom**.
6. Settings is where the owner changes the logo, the Philippines tax, or the PHP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Boldroom.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Boldroom uses it for the desk assistant: draft a reply, summarize **Diary · Boldroom**, or turn a education note into a customer message in the language of Philippines.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Boldroom uses it when a PHP document has to print in the script Manila actually uses. An invoice prefix `BOLD-0366`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Purchase Order Education stay readable in the local script. A post, a knowledge article, or a record title from **Purchase Order Education** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Boldroom in Manila
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in PHP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Philippines and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

