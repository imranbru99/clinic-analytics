# Vividyard

In Oslo, Vividyard runs Clinic Analytics as the daily book of the clinic, from the first quote to the paid invoice.

![Dashboard of Vividyard](docs/screenshots/dashboard.svg)

Clinic Analytics is the healthcare desk Vividyard runs in Oslo, Norway. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NOK. Tax is seeded as MVA at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Vividyard
- Admin at `/admin` with a dashboard that counts every book in NOK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VIVI-0298`
- Three roles: owner, lead, and floor
- Sample rows that name Vividyard and are not the rows of another app
- Chat on the public site
- Norway profile: NOK, MVA 25%, timezone Europe/Oslo, locale nb_NO, address 398 Karl Johans gate
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Vividyard uses Clinic Analytics to keep the day's work in Oslo: the main record, the people who pay, the money in NOK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, MVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VIVI-0298`

This copy is seeded for Norway (NOK, MVA 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Vividyard only.

## Books

### Clinic Analytics

Table `b0298_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Quantity** (`quantity_count`, int)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Clinic Analytics record 1 · Elena Lind Vividyard · Vividyard · 902.00
- Clinic Analytics record 2 · Jonas Keller Vividyard · Vividyard · 926.00
- Clinic Analytics record 3 · Ines Lind Vividyard · Vividyard · 950.00
- Clinic Analytics record 4 · Hugo Keller Vividyard · Vividyard · 974.00

### Accounts · Clinic Analytics

Table `b0298_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Balance** (`balance_due`, decimal)
- **Customer since** (`since_on`, date)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Clinic Analytics party 1 · Greta Lind Vividyard · Vividyard · 913.00
- Clinic Analytics party 2 · Luca Keller Vividyard · Vividyard · 937.00
- Clinic Analytics party 3 · Freya Lind Vividyard · Vividyard · 961.00
- Clinic Analytics party 4 · Mateo Keller Vividyard · Vividyard · 985.00

### Money · Vividyard

Table `b0298_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Clinic Analytics cash 1 · Clara Lind Vividyard · Vividyard · 924.00
- Clinic Analytics cash 2 · Soren Keller Vividyard · Vividyard · 948.00
- Clinic Analytics cash 3 · Petra Lind Vividyard · Vividyard · 972.00
- Clinic Analytics cash 4 · Nolan Keller Vividyard · Vividyard · 996.00

### Crew · Oslo

Table `b0298_crew`.

- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Clinic Analytics crew 1 · Elena Lind Vividyard · Vividyard · 935.00
- Clinic Analytics crew 2 · Jonas Keller Vividyard · Vividyard · 959.00
- Clinic Analytics crew 3 · Ines Lind Vividyard · Vividyard · 983.00
- Clinic Analytics crew 4 · Hugo Keller Vividyard · Vividyard · 1007.00

### Suppliers · Clinic Analytics

Table `b0298_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Clinic Analytics supply 1 · Greta Lind Vividyard · Vividyard · 946.00
- Clinic Analytics supply 2 · Luca Keller Vividyard · Vividyard · 970.00
- Clinic Analytics supply 3 · Freya Lind Vividyard · Vividyard · 994.00
- Clinic Analytics supply 4 · Mateo Keller Vividyard · Vividyard · 1018.00

### Diary · Vividyard

Table `b0298_diary`.

- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Clinic Analytics diary 1 · Clara Lind Vividyard · Vividyard · 957.00
- Clinic Analytics diary 2 · Soren Keller Vividyard · Vividyard · 981.00
- Clinic Analytics diary 3 · Petra Lind Vividyard · Vividyard · 1005.00
- Clinic Analytics diary 4 · Nolan Keller Vividyard · Vividyard · 1029.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Vividyard Owner | admin@example.com | password | Every book, settings, and users |
| Elena Lind Vividyard | manager@clinic-analytics.test | password | Money, crew, and suppliers |
| Jonas Keller Vividyard | staff@clinic-analytics.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Clinic Analytics**. The first sample already there is “Clinic Analytics record 1 · Elena Lind Vividyard · Vividyard”.
3. The lead checks **Money · Vividyard** and marks what was paid.
4. Crew changes go on **Crew · Oslo**. Supplier changes go on **Suppliers · Clinic Analytics**.
5. The day closes with a line on **Diary · Vividyard**.
6. Settings is where the owner changes the logo, the Norway tax, or the NOK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Vividyard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Vividyard uses it for the desk assistant: draft a reply, summarize **Diary · Vividyard**, or turn a healthcare note into a customer message in the language of Norway.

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

Vividyard uses it when a NOK document has to print in the script Oslo actually uses. An invoice prefix `VIVI-0298`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Clinic Analytics stay readable in the local script. A post, a knowledge article, or a record title from **Clinic Analytics** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Vividyard in Oslo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in NOK
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Norway and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

