# Beacongate

Approval Professional at Beacongate is how a Nairobi office opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Beacongate](docs/screenshots/dashboard.svg)

Approval Professional is the professional services desk Beacongate runs in Nairobi, Kenya. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KES. Tax is seeded as VAT at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Beacongate
- Admin at `/admin` with a dashboard that counts every book in KES
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BEAC-0628`
- Three roles: owner, lead, and floor
- Sample rows that name Beacongate and are not the rows of another app
- Chat on the public site
- Kenya profile: KES, VAT 16%, timezone Africa/Nairobi, locale en_KE, address 728 Kenyatta Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Beacongate uses Approval Professional to keep the day's work in Nairobi: the main record, the people who pay, the money in KES, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BEAC-0628`

This copy is seeded for Kenya (KES, VAT 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Beacongate only.

## Books

### Approval Professional

Table `b0628_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Fee** (`fee_amount`, decimal)
- **Billable** (`billable`, bool)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Approval Professional record 1 · Amara Bello Beacongate · Beacongate · 2372.00
- Approval Professional record 2 · Chika Diallo Beacongate · Beacongate · 2396.00
- Approval Professional record 3 · Kwame Bello Beacongate · Beacongate · 2420.00
- Approval Professional record 4 · Amina Diallo Beacongate · Beacongate · 2444.00

### Accounts · Approval Professional

Table `b0628_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Quantity** (`quantity_count`, int)
- **Amount** (`money_amount`, decimal)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Approval Professional party 1 · Jelani Bello Beacongate · Beacongate · 2383.00
- Approval Professional party 2 · Zuri Diallo Beacongate · Beacongate · 2407.00
- Approval Professional party 3 · Kofi Bello Beacongate · Beacongate · 2431.00
- Approval Professional party 4 · Ayo Diallo Beacongate · Beacongate · 2455.00

### Money · Beacongate

Table `b0628_cash`.

- **Money record** (`money_title`, string)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Approval Professional cash 1 · Imani Bello Beacongate · Beacongate · 2394.00
- Approval Professional cash 2 · Thabo Diallo Beacongate · Beacongate · 2418.00
- Approval Professional cash 3 · Nia Bello Beacongate · Beacongate · 2442.00
- Approval Professional cash 4 · Sefu Diallo Beacongate · Beacongate · 2466.00

### Crew · Nairobi

Table `b0628_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Review** (`review_on`, date)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Approval Professional crew 1 · Amara Bello Beacongate · Beacongate · 2405.00
- Approval Professional crew 2 · Chika Diallo Beacongate · Beacongate · 2429.00
- Approval Professional crew 3 · Kwame Bello Beacongate · Beacongate · 2453.00
- Approval Professional crew 4 · Amina Diallo Beacongate · Beacongate · 2477.00

### Suppliers · Approval Professional

Table `b0628_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Approval Professional supply 1 · Jelani Bello Beacongate · Beacongate · 2416.00
- Approval Professional supply 2 · Zuri Diallo Beacongate · Beacongate · 2440.00
- Approval Professional supply 3 · Kofi Bello Beacongate · Beacongate · 2464.00
- Approval Professional supply 4 · Ayo Diallo Beacongate · Beacongate · 2488.00

### Diary · Beacongate

Table `b0628_diary`.

- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Minutes** (`minutes_spent`, int)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Approval Professional diary 1 · Imani Bello Beacongate · Beacongate · 2427.00
- Approval Professional diary 2 · Thabo Diallo Beacongate · Beacongate · 2451.00
- Approval Professional diary 3 · Nia Bello Beacongate · Beacongate · 2475.00
- Approval Professional diary 4 · Sefu Diallo Beacongate · Beacongate · 2499.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Beacongate Owner | admin@example.com | password | Every book, settings, and users |
| Amara Bello Beacongate | manager@approval-professional.test | password | Money, crew, and suppliers |
| Chika Diallo Beacongate | staff@approval-professional.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Approval Professional**. The first sample already there is “Approval Professional record 1 · Amara Bello Beacongate · Beacongate”.
3. The lead checks **Money · Beacongate** and marks what was paid.
4. Crew changes go on **Crew · Nairobi**. Supplier changes go on **Suppliers · Approval Professional**.
5. The day closes with a line on **Diary · Beacongate**.
6. Settings is where the owner changes the logo, the Kenya tax, or the KES label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Beacongate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Beacongate uses it for the desk assistant: draft a reply, summarize **Diary · Beacongate**, or turn a professional services note into a customer message in the language of Kenya.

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

Beacongate uses it when a KES document has to print in the script Nairobi actually uses. An invoice prefix `BEAC-0628`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Approval Professional stay readable in the local script. A post, a knowledge article, or a record title from **Approval Professional** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Beacongate in Nairobi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in KES
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Kenya and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

