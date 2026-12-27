# Deploying Gym System to Cloudflare (option B)

The PHP site runs in a **Cloudflare Container** (PHP 8.2 + Apache, see `Dockerfile`).
A small Worker (`src/index.ts`, `wrangler.jsonc`) sends every request to it.
The database is **Postgres on Supabase** (`database/gym_postgres.sql`), project `gym-system`, Sydney region.
Locally, nothing changes: the site still uses MAMP's MySQL.

Deploys run on **GitHub Actions** (`.github/workflows/deploy.yml`): every push to `main` builds the
container on GitHub's servers and deploys it. Docker is not needed on your PC.

## What you need

| Item | Cost | Notes |
|---|---|---|
| Cloudflare account on **Workers Paid** | $5 USD/month | Required for Containers |
| Supabase project | Free | Free projects pause after about a week with no activity; open the dashboard to wake it |

## One-time setup

1. **Supabase** (done): project created, `database/gym_postgres.sql` run in the SQL Editor.
   The session pooler host and user are in `wrangler.jsonc`. Only the password is secret.
2. **Cloudflare:** Workers & Pages → Plans → subscribe to **Workers Paid**.
3. **Cloudflare API token:** My Profile → API Tokens → Create Token → template
   **Edit Cloudflare Workers** → Continue → Create. Copy the token.
4. **Cloudflare account ID:** Workers & Pages overview page, right-hand side (**Account ID**).
5. **GitHub secrets:** repo → Settings → Secrets and variables → Actions → New repository secret. Add:
   - `CLOUDFLARE_API_TOKEN`: the token from step 3
   - `CLOUDFLARE_ACCOUNT_ID`: the ID from step 4
   - `DB_PASS`: the Supabase database password
6. **Deploy:** push to `main`, or GitHub → Actions → *Deploy to Cloudflare* → Run workflow.
   The first deploy can take several minutes. The address is shown in the job log, like
   `https://gym-system.<your-subdomain>.workers.dev`.

## Things to know

- **The container sleeps** after 10 minutes without visitors (no compute cost while asleep).
  The first visit afterwards takes a few seconds while it wakes up.
- **Its disk is not permanent.** Data in Supabase is safe, but anything written to the
  container is lost when it sleeps: uploaded timetable images disappear and everyone is logged out.
  The images that come with the site are fine.
- **Demo data:** because this is a portfolio, the demo accounts are public. Visitors can change
  or delete data; run `database/gym_postgres.sql` again in Supabase to reset it.

## Deploying from your PC instead (optional)

Needs Docker Desktop running and Node.js 22.19 or newer:

```powershell
npm install
npx wrangler login
npx wrangler deploy
npx wrangler secret put DB_PASS
```

## Testing against Supabase locally (optional)

Create a file named `.dev.vars` in the project folder (it is ignored by Git) containing one line:
`DB_PASS=your-supabase-password`. Then start PHP with the Supabase settings from `wrangler.jsonc`
in the environment (`DB_DRIVER=pgsql`, `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`)
and the `pdo_pgsql` extension loaded.
