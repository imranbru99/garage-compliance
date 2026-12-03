# Ridgeloft

For automotive in Mexico City, Ridgeloft uses Garage Compliance instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Ridgeloft](docs/screenshots/dashboard.svg)

Garage Compliance is the automotive desk Ridgeloft runs in Mexico City, Mexico. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MXN. Tax is seeded as IVA at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Ridgeloft
- Admin at `/admin` with a dashboard that counts every book in MXN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIDG-0744`
- Three roles: owner, lead, and floor
- Sample rows that name Ridgeloft and are not the rows of another app
- Chat on the public site
- Mexico profile: MXN, IVA 16%, timezone America/Mexico_City, locale es_MX, address 844 Avenida Reforma
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Ridgeloft uses Garage Compliance to keep the day's work in Mexico City: the main record, the people who pay, the money in MXN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIDG-0744`

This copy is seeded for Mexico (MXN, IVA 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Ridgeloft only.

## Books

### Garage Compliance

Table `b0744_record`.

- **Control** (`control_name`, string)
- **Rule reference** (`rule_ref`, string)
- **Findings** (`finding_count`, int)
- **Reference** (`reference_code`, string)
- **Quantity** (`quantity_count`, int)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Garage Compliance record 1 · Mateo Santos Ridgeloft · Ridgeloft · 4576.00
- Garage Compliance record 2 · Sofia Oliveira Ridgeloft · Ridgeloft · 4600.00
- Garage Compliance record 3 · Camila Santos Ridgeloft · Ridgeloft · 4624.00
- Garage Compliance record 4 · Andre Oliveira Ridgeloft · Ridgeloft · 4648.00

### Accounts · Garage Compliance

Table `b0744_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Due** (`due_on`, date)
- **Channel** (`channel_name`, string)
- **Condition** (`condition_note`, text)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Garage Compliance party 1 · Lucia Santos Ridgeloft · Ridgeloft · 4587.00
- Garage Compliance party 2 · Diego Oliveira Ridgeloft · Ridgeloft · 4611.00
- Garage Compliance party 3 · Valentina Santos Ridgeloft · Ridgeloft · 4635.00
- Garage Compliance party 4 · Noah Oliveira Ridgeloft · Ridgeloft · 4659.00

### Money · Ridgeloft

Table `b0744_cash`.

- **Payer** (`payer_name`, string)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Garage Compliance cash 1 · Isabella Santos Ridgeloft · Ridgeloft · 4598.00
- Garage Compliance cash 2 · Leo Oliveira Ridgeloft · Ridgeloft · 4622.00
- Garage Compliance cash 3 · Maya Santos Ridgeloft · Ridgeloft · 4646.00
- Garage Compliance cash 4 · Owen Oliveira Ridgeloft · Ridgeloft · 4670.00

### Crew · Mexico City

Table `b0744_crew`.

- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Garage Compliance crew 1 · Mateo Santos Ridgeloft · Ridgeloft · 4609.00
- Garage Compliance crew 2 · Sofia Oliveira Ridgeloft · Ridgeloft · 4633.00
- Garage Compliance crew 3 · Camila Santos Ridgeloft · Ridgeloft · 4657.00
- Garage Compliance crew 4 · Andre Oliveira Ridgeloft · Ridgeloft · 4681.00

### Suppliers · Garage Compliance

Table `b0744_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Minimum order** (`min_order`, int)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Garage Compliance supply 1 · Lucia Santos Ridgeloft · Ridgeloft · 4620.00
- Garage Compliance supply 2 · Diego Oliveira Ridgeloft · Ridgeloft · 4644.00
- Garage Compliance supply 3 · Valentina Santos Ridgeloft · Ridgeloft · 4668.00
- Garage Compliance supply 4 · Noah Oliveira Ridgeloft · Ridgeloft · 4692.00

### Diary · Ridgeloft

Table `b0744_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Garage Compliance diary 1 · Isabella Santos Ridgeloft · Ridgeloft · 4631.00
- Garage Compliance diary 2 · Leo Oliveira Ridgeloft · Ridgeloft · 4655.00
- Garage Compliance diary 3 · Maya Santos Ridgeloft · Ridgeloft · 4679.00
- Garage Compliance diary 4 · Owen Oliveira Ridgeloft · Ridgeloft · 4703.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Ridgeloft Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Santos Ridgeloft | manager@garage-compliance.test | password | Money, crew, and suppliers |
| Sofia Oliveira Ridgeloft | staff@garage-compliance.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Garage Compliance**. The first sample already there is “Garage Compliance record 1 · Mateo Santos Ridgeloft · Ridgeloft”.
3. The lead checks **Money · Ridgeloft** and marks what was paid.
4. Crew changes go on **Crew · Mexico City**. Supplier changes go on **Suppliers · Garage Compliance**.
5. The day closes with a line on **Diary · Ridgeloft**.
6. Settings is where the owner changes the logo, the Mexico tax, or the MXN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Ridgeloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Ridgeloft uses it for the desk assistant: draft a reply, summarize **Diary · Ridgeloft**, or turn a automotive note into a customer message in the language of Mexico.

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

Ridgeloft uses it when a MXN document has to print in the script Mexico City actually uses. An invoice prefix `RIDG-0744`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Garage Compliance stay readable in the local script. A post, a knowledge article, or a record title from **Garage Compliance** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Ridgeloft in Mexico City
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in MXN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Mexico and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

