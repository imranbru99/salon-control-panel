# Fieldloft

Salon Control Panel at Fieldloft is how a Lisbon salon opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Fieldloft](docs/screenshots/dashboard.svg)

Salon Control Panel is the salon and wellness desk Fieldloft runs in Lisbon, Portugal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fieldloft
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FIEL-0708`
- Three roles: owner, lead, and floor
- Sample rows that name Fieldloft and are not the rows of another app
- Chat on the public site
- Portugal profile: EUR, IVA 23%, timezone Europe/Lisbon, locale pt_PT, address 808 Avenida da Liberdade
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fieldloft uses Salon Control Panel to keep the day's work in Lisbon: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FIEL-0708`

This copy is seeded for Portugal (EUR, IVA 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fieldloft only.

## Books

### Salon Control Panel

Table `b0708_record`.

- **Service** (`service_name`, string)
- **Stylist** (`stylist_name`, string)
- **Retail added** (`retail_added`, bool)
- **Opened** (`opened_on`, date)
- **Condition** (`condition_note`, text)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Salon Control Panel record 1 · Elena Lind Fieldloft · Fieldloft · 3892.00
- Salon Control Panel record 2 · Jonas Keller Fieldloft · Fieldloft · 3916.00
- Salon Control Panel record 3 · Ines Lind Fieldloft · Fieldloft · 3940.00
- Salon Control Panel record 4 · Hugo Keller Fieldloft · Fieldloft · 3964.00

### Accounts · Salon Control Panel

Table `b0708_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Opened** (`opened_on`, date)
- **Channel** (`channel_name`, string)
- **Amount** (`money_amount`, decimal)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Salon Control Panel party 1 · Greta Lind Fieldloft · Fieldloft · 3903.00
- Salon Control Panel party 2 · Luca Keller Fieldloft · Fieldloft · 3927.00
- Salon Control Panel party 3 · Freya Lind Fieldloft · Fieldloft · 3951.00
- Salon Control Panel party 4 · Mateo Keller Fieldloft · Fieldloft · 3975.00

### Money · Fieldloft

Table `b0708_cash`.

- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Salon Control Panel cash 1 · Clara Lind Fieldloft · Fieldloft · 3914.00
- Salon Control Panel cash 2 · Soren Keller Fieldloft · Fieldloft · 3938.00
- Salon Control Panel cash 3 · Petra Lind Fieldloft · Fieldloft · 3962.00
- Salon Control Panel cash 4 · Nolan Keller Fieldloft · Fieldloft · 3986.00

### Crew · Lisbon

Table `b0708_crew`.

- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Salon Control Panel crew 1 · Elena Lind Fieldloft · Fieldloft · 3925.00
- Salon Control Panel crew 2 · Jonas Keller Fieldloft · Fieldloft · 3949.00
- Salon Control Panel crew 3 · Ines Lind Fieldloft · Fieldloft · 3973.00
- Salon Control Panel crew 4 · Hugo Keller Fieldloft · Fieldloft · 3997.00

### Suppliers · Salon Control Panel

Table `b0708_supply`.

- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Salon Control Panel supply 1 · Greta Lind Fieldloft · Fieldloft · 3936.00
- Salon Control Panel supply 2 · Luca Keller Fieldloft · Fieldloft · 3960.00
- Salon Control Panel supply 3 · Freya Lind Fieldloft · Fieldloft · 3984.00
- Salon Control Panel supply 4 · Mateo Keller Fieldloft · Fieldloft · 4008.00

### Diary · Fieldloft

Table `b0708_diary`.

- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Salon Control Panel diary 1 · Clara Lind Fieldloft · Fieldloft · 3947.00
- Salon Control Panel diary 2 · Soren Keller Fieldloft · Fieldloft · 3971.00
- Salon Control Panel diary 3 · Petra Lind Fieldloft · Fieldloft · 3995.00
- Salon Control Panel diary 4 · Nolan Keller Fieldloft · Fieldloft · 4019.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fieldloft Owner | admin@example.com | password | Every book, settings, and users |
| Elena Lind Fieldloft | manager@salon-control-panel.test | password | Money, crew, and suppliers |
| Jonas Keller Fieldloft | staff@salon-control-panel.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Salon Control Panel**. The first sample already there is “Salon Control Panel record 1 · Elena Lind Fieldloft · Fieldloft”.
3. The lead checks **Money · Fieldloft** and marks what was paid.
4. Crew changes go on **Crew · Lisbon**. Supplier changes go on **Suppliers · Salon Control Panel**.
5. The day closes with a line on **Diary · Fieldloft**.
6. Settings is where the owner changes the logo, the Portugal tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fieldloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fieldloft uses it for the desk assistant: draft a reply, summarize **Diary · Fieldloft**, or turn a salon and wellness note into a customer message in the language of Portugal.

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

Fieldloft uses it when a EUR document has to print in the script Lisbon actually uses. An invoice prefix `FIEL-0708`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Salon Control Panel stay readable in the local script. A post, a knowledge article, or a record title from **Salon Control Panel** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fieldloft in Lisbon
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this salon and wellness desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Portugal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

