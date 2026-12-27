# Hosting options: putting Gym System online

**Status:** option B chosen (27 Dec 2026), for a portfolio demo. Setup steps: [deploy-cloudflare.md](deploy-cloudflare.md).

Gym System is PHP + MySQL. These are the ways to put it online with Cloudflare and Supabase.

## The key fact

- **Cloudflare Pages and Workers cannot run PHP.** Workers officially support JavaScript, TypeScript, Python and Rust. PHP only works through the experimental community php-wasm project, which is not suitable for a full app.
- **Cloudflare Containers can run PHP.** They run any Docker image, so a PHP + Apache image with this project works. They need the Workers Paid plan.
- Containers do not include MySQL, so the database has to be hosted somewhere else, for example on Supabase (Postgres).

## Options

| Option | Code changes | Cost | Notes |
|---|---|---|---|
| **A. Rebuild on Supabase + Cloudflare Pages** | Big rewrite: PHP becomes HTML + JavaScript using Supabase | Free tiers | Supabase Auth for login, row-level security for roles, Supabase Storage for images. Nothing to run or maintain yourself. |
| **B. PHP in Cloudflare Containers + Supabase Postgres** | Small: add a Dockerfile, move the SQL from MySQL to Postgres, read the DB login from settings | $5 USD/month and up (Workers Paid) | Keeps the PHP code and all fixes up to v1.2.0. Containers launched in public beta in mid-2025. |
| **C. Cloudflare Tunnel to the local PC** | None | Free | Public URL, but only works while the PC and MAMP are running. |

## Option B in more detail

- **Workers Paid plan:** $5 USD/month. It includes 25 GiB-hours of memory, 375 vCPU-minutes and 200 GB-hours of disk per month. Usage beyond that is billed per second.
- **Steps:**
  1. Write a Dockerfile (PHP 8.2 + Apache + `pdo_pgsql`).
  2. Convert `database/gym.sql` from MySQL to Postgres and load it into Supabase.
  3. Move the database login out of `functions/functions.php` into environment settings.
  4. Deploy with Wrangler and connect the GitHub repo.

## Needed before starting

- **Option A or B:** a Supabase project (its Project URL, plus its anon key for A or its database connection string for B).
- **Option B:** a Cloudflare account on the Workers Paid plan.
- **Option A or C:** a free Cloudflare account.

## Sources

- [Cloudflare Workers – Languages](https://developers.cloudflare.com/workers/languages/)
- [Cloudflare Containers](https://developers.cloudflare.com/containers/)
- [Cloudflare Containers – Pricing](https://developers.cloudflare.com/containers/pricing/)
- [Containers public beta announcement](https://blog.cloudflare.com/containers-are-available-in-public-beta-for-simple-global-and-programmable/)
