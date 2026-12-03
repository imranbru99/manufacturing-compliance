# Crownhouse

Crownhouse keeps Manufacturing Compliance on one screen so a manufacturing team in Jakarta can see jobs, stock, and cash together.

![Dashboard of Crownhouse](docs/screenshots/dashboard.svg)

Manufacturing Compliance is the manufacturing desk Crownhouse runs in Jakarta, Indonesia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in IDR. Tax is seeded as PPN at 11%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Crownhouse
- Admin at `/admin` with a dashboard that counts every book in IDR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CROW-0179`
- Three roles: owner, lead, and floor
- Sample rows that name Crownhouse and are not the rows of another app
- Chat on the public site
- Indonesia profile: IDR, PPN 11%, timezone Asia/Jakarta, locale id_ID, address 279 Jalan Sudirman
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Crownhouse uses Manufacturing Compliance to keep the day's work in Jakarta: the main record, the people who pay, the money in IDR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, PPN, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CROW-0179`

This copy is seeded for Indonesia (IDR, PPN 11%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Crownhouse only.

## Books

### Manufacturing Compliance

Table `b0179_record`.

- **Control** (`control_name`, string)
- **Rule reference** (`rule_ref`, string)
- **Checked** (`checked_on`, date)
- **Good quantity** (`qty_good`, int)
- **Reference** (`reference_code`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Manufacturing Compliance record 1 · Hana Wong Crownhouse · Crownhouse · 3441.00
- Manufacturing Compliance record 2 · Kenji Chen Crownhouse · Crownhouse · 3465.00
- Manufacturing Compliance record 3 · Mei Wong Crownhouse · Crownhouse · 3489.00
- Manufacturing Compliance record 4 · Sora Chen Crownhouse · Crownhouse · 3513.00

### Accounts · Manufacturing Compliance

Table `b0179_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Account note** (`account_note`, text)
- **Tax** (`tax_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Manufacturing Compliance party 1 · Minh Wong Crownhouse · Crownhouse · 3452.00
- Manufacturing Compliance party 2 · Aya Chen Crownhouse · Crownhouse · 3476.00
- Manufacturing Compliance party 3 · Wei Wong Crownhouse · Crownhouse · 3500.00
- Manufacturing Compliance party 4 · Haruto Chen Crownhouse · Crownhouse · 3524.00

### Money · Crownhouse

Table `b0179_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Manufacturing Compliance cash 1 · Linh Wong Crownhouse · Crownhouse · 3463.00
- Manufacturing Compliance cash 2 · Jiwoo Chen Crownhouse · Crownhouse · 3487.00
- Manufacturing Compliance cash 3 · An Wong Crownhouse · Crownhouse · 3511.00
- Manufacturing Compliance cash 4 · Riku Chen Crownhouse · Crownhouse · 3535.00

### Crew · Jakarta

Table `b0179_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Manufacturing Compliance crew 1 · Hana Wong Crownhouse · Crownhouse · 3474.00
- Manufacturing Compliance crew 2 · Kenji Chen Crownhouse · Crownhouse · 3498.00
- Manufacturing Compliance crew 3 · Mei Wong Crownhouse · Crownhouse · 3522.00
- Manufacturing Compliance crew 4 · Sora Chen Crownhouse · Crownhouse · 3546.00

### Suppliers · Manufacturing Compliance

Table `b0179_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Supplier contact** (`contact_name`, string)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Manufacturing Compliance supply 1 · Minh Wong Crownhouse · Crownhouse · 3485.00
- Manufacturing Compliance supply 2 · Aya Chen Crownhouse · Crownhouse · 3509.00
- Manufacturing Compliance supply 3 · Wei Wong Crownhouse · Crownhouse · 3533.00
- Manufacturing Compliance supply 4 · Haruto Chen Crownhouse · Crownhouse · 3557.00

### Diary · Crownhouse

Table `b0179_diary`.

- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Manufacturing Compliance diary 1 · Linh Wong Crownhouse · Crownhouse · 3496.00
- Manufacturing Compliance diary 2 · Jiwoo Chen Crownhouse · Crownhouse · 3520.00
- Manufacturing Compliance diary 3 · An Wong Crownhouse · Crownhouse · 3544.00
- Manufacturing Compliance diary 4 · Riku Chen Crownhouse · Crownhouse · 3568.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Crownhouse Owner | admin@example.com | password | Every book, settings, and users |
| Hana Wong Crownhouse | manager@manufacturing-compliance.test | password | Money, crew, and suppliers |
| Kenji Chen Crownhouse | staff@manufacturing-compliance.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Manufacturing Compliance**. The first sample already there is “Manufacturing Compliance record 1 · Hana Wong Crownhouse · Crownhouse”.
3. The lead checks **Money · Crownhouse** and marks what was paid.
4. Crew changes go on **Crew · Jakarta**. Supplier changes go on **Suppliers · Manufacturing Compliance**.
5. The day closes with a line on **Diary · Crownhouse**.
6. Settings is where the owner changes the logo, the Indonesia tax, or the IDR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Crownhouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Crownhouse uses it for the desk assistant: draft a reply, summarize **Diary · Crownhouse**, or turn a manufacturing note into a customer message in the language of Indonesia.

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

Crownhouse uses it when a IDR document has to print in the script Jakarta actually uses. An invoice prefix `CROW-0179`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Manufacturing Compliance stay readable in the local script. A post, a knowledge article, or a record title from **Manufacturing Compliance** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Crownhouse in Jakarta
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in IDR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Indonesia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

