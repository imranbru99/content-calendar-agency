# Atlasfield

Atlasfield's Content Calendar Agency is the professional services record: a customer, a job, a price, and the person who did the work.

![Dashboard of Atlasfield](docs/screenshots/dashboard.svg)

Content Calendar Agency is the professional services desk Atlasfield runs in Buenos Aires, Argentina. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ARS. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Atlasfield
- Admin at `/admin` with a dashboard that counts every book in ARS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ATLA-0655`
- Three roles: owner, lead, and floor
- Sample rows that name Atlasfield and are not the rows of another app
- Chat on the public site
- Argentina profile: ARS, IVA 21%, timezone America/Argentina/Buenos_Aires, locale es_AR, address 755 Avenida Corrientes
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Atlasfield uses Content Calendar Agency to keep the day's work in Buenos Aires: the main record, the people who pay, the money in ARS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ATLA-0655`

This copy is seeded for Argentina (ARS, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Atlasfield only.

## Books

### Content Calendar Agency

Table `b0655_record`.

- **Matter** (`matter_code`, string)
- **Opened** (`opened_on`, date)
- **Hours** (`hours_logged`, decimal)
- **Billable** (`billable`, bool)
- **Location** (`location_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Content Calendar Agency record 1 · Mateo Duarte Atlasfield · Atlasfield · 2885.00
- Content Calendar Agency record 2 · Sofia Cunha Atlasfield · Atlasfield · 2909.00
- Content Calendar Agency record 3 · Camila Duarte Atlasfield · Atlasfield · 2933.00
- Content Calendar Agency record 4 · Andre Cunha Atlasfield · Atlasfield · 2957.00

### Accounts · Content Calendar Agency

Table `b0655_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Due** (`due_on`, date)
- **Location** (`location_name`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Content Calendar Agency party 1 · Lucia Duarte Atlasfield · Atlasfield · 2896.00
- Content Calendar Agency party 2 · Diego Cunha Atlasfield · Atlasfield · 2920.00
- Content Calendar Agency party 3 · Valentina Duarte Atlasfield · Atlasfield · 2944.00
- Content Calendar Agency party 4 · Noah Cunha Atlasfield · Atlasfield · 2968.00

### Money · Atlasfield

Table `b0655_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Content Calendar Agency cash 1 · Isabella Duarte Atlasfield · Atlasfield · 2907.00
- Content Calendar Agency cash 2 · Leo Cunha Atlasfield · Atlasfield · 2931.00
- Content Calendar Agency cash 3 · Maya Duarte Atlasfield · Atlasfield · 2955.00
- Content Calendar Agency cash 4 · Owen Cunha Atlasfield · Atlasfield · 2979.00

### Crew · Buenos Aires

Table `b0655_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Content Calendar Agency crew 1 · Mateo Duarte Atlasfield · Atlasfield · 2918.00
- Content Calendar Agency crew 2 · Sofia Cunha Atlasfield · Atlasfield · 2942.00
- Content Calendar Agency crew 3 · Camila Duarte Atlasfield · Atlasfield · 2966.00
- Content Calendar Agency crew 4 · Andre Cunha Atlasfield · Atlasfield · 2990.00

### Suppliers · Content Calendar Agency

Table `b0655_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Content Calendar Agency supply 1 · Lucia Duarte Atlasfield · Atlasfield · 2929.00
- Content Calendar Agency supply 2 · Diego Cunha Atlasfield · Atlasfield · 2953.00
- Content Calendar Agency supply 3 · Valentina Duarte Atlasfield · Atlasfield · 2977.00
- Content Calendar Agency supply 4 · Noah Cunha Atlasfield · Atlasfield · 3001.00

### Diary · Atlasfield

Table `b0655_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Content Calendar Agency diary 1 · Isabella Duarte Atlasfield · Atlasfield · 2940.00
- Content Calendar Agency diary 2 · Leo Cunha Atlasfield · Atlasfield · 2964.00
- Content Calendar Agency diary 3 · Maya Duarte Atlasfield · Atlasfield · 2988.00
- Content Calendar Agency diary 4 · Owen Cunha Atlasfield · Atlasfield · 3012.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Atlasfield Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Duarte Atlasfield | manager@content-calendar-agency.test | password | Money, crew, and suppliers |
| Sofia Cunha Atlasfield | staff@content-calendar-agency.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Content Calendar Agency**. The first sample already there is “Content Calendar Agency record 1 · Mateo Duarte Atlasfield · Atlasfield”.
3. The lead checks **Money · Atlasfield** and marks what was paid.
4. Crew changes go on **Crew · Buenos Aires**. Supplier changes go on **Suppliers · Content Calendar Agency**.
5. The day closes with a line on **Diary · Atlasfield**.
6. Settings is where the owner changes the logo, the Argentina tax, or the ARS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Atlasfield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Atlasfield uses it for the desk assistant: draft a reply, summarize **Diary · Atlasfield**, or turn a professional services note into a customer message in the language of Argentina.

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

Atlasfield uses it when a ARS document has to print in the script Buenos Aires actually uses. An invoice prefix `ATLA-0655`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Content Calendar Agency stay readable in the local script. A post, a knowledge article, or a record title from **Content Calendar Agency** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Atlasfield in Buenos Aires
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in ARS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Argentina and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

