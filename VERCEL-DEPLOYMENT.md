# Bloomsfield on Vercel (PHP + MySQL)

This package is prepared for Vercel's Docker/Container deployment using FrankenPHP. Nothing is deployed by this package.

## Important
- Vercel runs the PHP app; it does not host the MySQL database. Use a reachable managed MySQL provider.
- Import `database/schema.sql` into the hosted MySQL database before first use.
- PHP login sessions are stored in the `app_sessions` MySQL table so they survive container replacement.
- Do not commit database passwords or `config/local.php`.
- Do not use this starter system with real student records until it has had a security review and backup/recovery testing.

## Vercel environment variables
In Vercel Project Settings > Environment Variables, add:

- `DB_HOST` — database hostname
- `DB_PORT` — usually `3306`
- `DB_NAME` — database name
- `DB_USER` — database username
- `DB_PASSWORD` — database password
- `APP_BASE_URL` — optional, your final Vercel URL, without trailing slash

Use the exact SSL/network settings required by your MySQL provider. The included PDO connection currently uses the provider's standard host/port credentials; if your provider requires a custom CA certificate or TLS PDO options, configure those before production use.

## Deploy steps
1. Create a GitHub repository and upload the contents of this folder (not the outer ZIP folder).
2. Create a hosted MySQL database and allow connections from the deployment environment according to the provider's instructions.
3. Import `database/schema.sql` using the provider's SQL console or database client.
4. Import the GitHub repository into Vercel.
5. Vercel should detect `Dockerfile.vercel` and use its Container deployment. If prompted to choose a framework, choose Container.
6. Add the environment variables above in Vercel, then deploy.
7. Open `/login.php` on the deployed domain.

## Create the first administrator
The included CLI script is not automatically run during Vercel deployment. For a safer first setup, run `scripts/create_admin.php` from a trusted local PHP environment configured with the same database credentials, then remove/disable the script from the deployed repository. Do not expose an admin-creation URL publicly.

## Notes
- `public/uploads` is not persistent storage on Vercel. Do not rely on files saved there; use object storage if file uploads are added.
- Vercel container instances are stateless and may scale to zero. The app database and session table are external persistent services.
- This package is a deployment adaptation, not a claim that the whole application has passed production QA.
