# Grovefield

Grovefield keeps Service Menu Manager on one screen so a salon and wellness team in Singapore can see jobs, stock, and cash together.

![Dashboard of Grovefield](docs/screenshots/dashboard.svg)

Service Menu Manager is the salon and wellness desk Grovefield runs in Singapore, Singapore. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SGD. Tax is seeded as GST at 9%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Grovefield
- Admin at `/admin` with a dashboard that counts every book in SGD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `GROV-0683`
- Three roles: owner, lead, and floor
- Sample rows that name Grovefield and are not the rows of another app
- Chat on the public site
- Singapore profile: SGD, GST 9%, timezone Asia/Singapore, locale en_SG, address 783 Orchard Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Grovefield uses Service Menu Manager to keep the day's work in Singapore: the main record, the people who pay, the money in SGD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `GROV-0683`

This copy is seeded for Singapore (SGD, GST 9%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Grovefield only.

## Books

### Service Menu Manager

Table `b0683_record`.

- **Dish** (`dish_name`, string)
- **Course** (`course_name`, select)
- **Allergens** (`allergen_note`, string)
- **Recipe note** (`recipe_note`, text)
- **Window start** (`window_start`, datetime)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Service Menu Manager record 1 · Hana Park Grovefield · Grovefield · 3417.00
- Service Menu Manager record 2 · Kenji Kim Grovefield · Grovefield · 3441.00
- Service Menu Manager record 3 · Mei Park Grovefield · Grovefield · 3465.00
- Service Menu Manager record 4 · Sora Kim Grovefield · Grovefield · 3489.00

### Accounts · Service Menu Manager

Table `b0683_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Owner** (`owner_name`, string)
- **Handler** (`handler_name`, string)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Service Menu Manager party 1 · Minh Park Grovefield · Grovefield · 3428.00
- Service Menu Manager party 2 · Aya Kim Grovefield · Grovefield · 3452.00
- Service Menu Manager party 3 · Wei Park Grovefield · Grovefield · 3476.00
- Service Menu Manager party 4 · Haruto Kim Grovefield · Grovefield · 3500.00

### Money · Grovefield

Table `b0683_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Net** (`net_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Service Menu Manager cash 1 · Linh Park Grovefield · Grovefield · 3439.00
- Service Menu Manager cash 2 · Jiwoo Kim Grovefield · Grovefield · 3463.00
- Service Menu Manager cash 3 · An Park Grovefield · Grovefield · 3487.00
- Service Menu Manager cash 4 · Riku Kim Grovefield · Grovefield · 3511.00

### Crew · Singapore

Table `b0683_crew`.

- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Service Menu Manager crew 1 · Hana Park Grovefield · Grovefield · 3450.00
- Service Menu Manager crew 2 · Kenji Kim Grovefield · Grovefield · 3474.00
- Service Menu Manager crew 3 · Mei Park Grovefield · Grovefield · 3498.00
- Service Menu Manager crew 4 · Sora Kim Grovefield · Grovefield · 3522.00

### Suppliers · Service Menu Manager

Table `b0683_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Service Menu Manager supply 1 · Minh Park Grovefield · Grovefield · 3461.00
- Service Menu Manager supply 2 · Aya Kim Grovefield · Grovefield · 3485.00
- Service Menu Manager supply 3 · Wei Park Grovefield · Grovefield · 3509.00
- Service Menu Manager supply 4 · Haruto Kim Grovefield · Grovefield · 3533.00

### Diary · Grovefield

Table `b0683_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Service Menu Manager diary 1 · Linh Park Grovefield · Grovefield · 3472.00
- Service Menu Manager diary 2 · Jiwoo Kim Grovefield · Grovefield · 3496.00
- Service Menu Manager diary 3 · An Park Grovefield · Grovefield · 3520.00
- Service Menu Manager diary 4 · Riku Kim Grovefield · Grovefield · 3544.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Grovefield Owner | admin@example.com | password | Every book, settings, and users |
| Hana Park Grovefield | manager@service-menu-manager.test | password | Money, crew, and suppliers |
| Kenji Kim Grovefield | staff@service-menu-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Service Menu Manager**. The first sample already there is “Service Menu Manager record 1 · Hana Park Grovefield · Grovefield”.
3. The lead checks **Money · Grovefield** and marks what was paid.
4. Crew changes go on **Crew · Singapore**. Supplier changes go on **Suppliers · Service Menu Manager**.
5. The day closes with a line on **Diary · Grovefield**.
6. Settings is where the owner changes the logo, the Singapore tax, or the SGD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Grovefield.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Grovefield uses it for the desk assistant: draft a reply, summarize **Diary · Grovefield**, or turn a salon and wellness note into a customer message in the language of Singapore.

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

Grovefield uses it when a SGD document has to print in the script Singapore actually uses. An invoice prefix `GROV-0683`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Service Menu Manager stay readable in the local script. A post, a knowledge article, or a record title from **Service Menu Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Grovefield in Singapore
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this salon and wellness desk
- Print a Unicode PDF of a record in SGD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Singapore and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

