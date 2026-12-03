# Driftdock

Mumbai is where Driftdock put Wholesale Catalog. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Driftdock](docs/screenshots/dashboard.svg)

Wholesale Catalog is the wholesale desk Driftdock runs in Mumbai, India. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in INR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Driftdock
- Admin at `/admin` with a dashboard that counts every book in INR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `DRIF-0830`
- Three roles: owner, lead, and floor
- Sample rows that name Driftdock and are not the rows of another app
- Chat on the public site
- India profile: INR, GST 18%, timezone Asia/Kolkata, locale en_IN, address 930 Linking Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Driftdock uses Wholesale Catalog to keep the day's work in Mumbai: the main record, the people who pay, the money in INR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `DRIF-0830`

This copy is seeded for India (INR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Driftdock only.

## Books

### Wholesale Catalog

Table `b0830_record`.

- **Order number** (`order_no`, string)
- **Account** (`account_name`, string)
- **Location** (`location_name`, string)
- **Handler** (`handler_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Wholesale Catalog record 1 · Amina Ali Driftdock · Driftdock · 1410.00
- Wholesale Catalog record 2 · Yusuf Akter Driftdock · Driftdock · 1434.00
- Wholesale Catalog record 3 · Noor Ali Driftdock · Driftdock · 1458.00
- Wholesale Catalog record 4 · Farid Akter Driftdock · Driftdock · 1482.00

### Accounts · Wholesale Catalog

Table `b0830_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Location** (`location_name`, string)
- **Approved** (`approved_flag`, bool)
- **Source** (`source_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Wholesale Catalog party 1 · Hana Ali Driftdock · Driftdock · 1421.00
- Wholesale Catalog party 2 · Imran Akter Driftdock · Driftdock · 1445.00
- Wholesale Catalog party 3 · Sadia Ali Driftdock · Driftdock · 1469.00
- Wholesale Catalog party 4 · Rahim Akter Driftdock · Driftdock · 1493.00

### Money · Driftdock

Table `b0830_cash`.

- **Reference** (`reference_code`, string)
- **Money note** (`money_note`, text)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Wholesale Catalog cash 1 · Lamia Ali Driftdock · Driftdock · 1432.00
- Wholesale Catalog cash 2 · Kabir Akter Driftdock · Driftdock · 1456.00
- Wholesale Catalog cash 3 · Nusrat Ali Driftdock · Driftdock · 1480.00
- Wholesale Catalog cash 4 · Tariq Akter Driftdock · Driftdock · 1504.00

### Crew · Mumbai

Table `b0830_crew`.

- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Wholesale Catalog crew 1 · Amina Ali Driftdock · Driftdock · 1443.00
- Wholesale Catalog crew 2 · Yusuf Akter Driftdock · Driftdock · 1467.00
- Wholesale Catalog crew 3 · Noor Ali Driftdock · Driftdock · 1491.00
- Wholesale Catalog crew 4 · Farid Akter Driftdock · Driftdock · 1515.00

### Suppliers · Wholesale Catalog

Table `b0830_supply`.

- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Wholesale Catalog supply 1 · Hana Ali Driftdock · Driftdock · 1454.00
- Wholesale Catalog supply 2 · Imran Akter Driftdock · Driftdock · 1478.00
- Wholesale Catalog supply 3 · Sadia Ali Driftdock · Driftdock · 1502.00
- Wholesale Catalog supply 4 · Rahim Akter Driftdock · Driftdock · 1526.00

### Diary · Driftdock

Table `b0830_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Wholesale Catalog diary 1 · Lamia Ali Driftdock · Driftdock · 1465.00
- Wholesale Catalog diary 2 · Kabir Akter Driftdock · Driftdock · 1489.00
- Wholesale Catalog diary 3 · Nusrat Ali Driftdock · Driftdock · 1513.00
- Wholesale Catalog diary 4 · Tariq Akter Driftdock · Driftdock · 1537.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Driftdock Owner | admin@example.com | password | Every book, settings, and users |
| Amina Ali Driftdock | manager@wholesale-catalog.test | password | Money, crew, and suppliers |
| Yusuf Akter Driftdock | staff@wholesale-catalog.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Wholesale Catalog**. The first sample already there is “Wholesale Catalog record 1 · Amina Ali Driftdock · Driftdock”.
3. The lead checks **Money · Driftdock** and marks what was paid.
4. Crew changes go on **Crew · Mumbai**. Supplier changes go on **Suppliers · Wholesale Catalog**.
5. The day closes with a line on **Diary · Driftdock**.
6. Settings is where the owner changes the logo, the India tax, or the INR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Driftdock.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Driftdock uses it for the desk assistant: draft a reply, summarize **Diary · Driftdock**, or turn a wholesale note into a customer message in the language of India.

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

Driftdock uses it when a INR document has to print in the script Mumbai actually uses. An invoice prefix `DRIF-0830`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Wholesale Catalog stay readable in the local script. A post, a knowledge article, or a record title from **Wholesale Catalog** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Driftdock in Mumbai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in INR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for India and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

