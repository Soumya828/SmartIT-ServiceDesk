# SmartIT Service Desk

## Quick Start

These are the minimal steps to run the website locally from first setup to viewing it in a browser.

1. Clone the repository:

```bash
git clone <repo-url> SmartIT-ServiceDesk
cd SmartIT-ServiceDesk
```

2. Install PHP dependencies:

```bash
composer install
```

3. Install Node dependencies and build the frontend assets:

```bash
npm install
npm run build
```

4. Create the environment file and application key:

```bash
cp .env.example .env
php artisan key:generate
```

5. Configure database settings in `.env` and then run migrations and seeders:

```bash
php artisan migrate --seed
```

6. Start the Laravel development server:

```bash
php artisan serve
```

7. Open the site in your browser at:

```
http://127.0.0.1:8000
```

---

Project overview

SmartIT Service Desk is an IT Service Management (ITSM) and IT Asset Management (ITAM) platform built on Laravel. It provides ticketing, asset inventory, software inventory, automation rules, and a cross-platform endpoint agent for inventory and heartbeat reporting.

Features

- Ticket lifecycle management with categories, priorities, SLA policies and comments.
- Asset inventory with hardware, network and warranty details.
- Software inventory and license tracking.
- Role-Based Access Control (RBAC) with permissions and policies.
- Agent API for endpoint registration, inventory sync and heartbeat reporting.
- Automation rules and actions to create tickets or notify users.
- Audit logging for administrative actions.

Technology stack

- Backend: PHP 8.2, Laravel 12
- Frontend: Blade templates, Vite
- Database: MySQL / MariaDB (configurable via .env)
- Background jobs: Laravel Queues (Redis recommended)
- Agent: Go (cross-platform) with `github.com/kardianos/service`

Installation steps

1. Clone the repository:

```bash
git clone <repo-url> SmartIT-ServiceDesk
cd SmartIT-ServiceDesk
```

2. Install PHP dependencies:

```bash
composer install --no-dev --optimize-autoloader
```

3. Install Node dependencies and build frontend assets (development):

```bash
npm install
npm run build
```

4. Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

5. Configure `.env` values (DB, mail, queue driver, APP_URL, etc.). See Environment configuration below.

6. Run migrations and seeders:

```bash
php artisan migrate --seed
```

Environment configuration

Important `.env` variables:

```
APP_NAME=SmartIT
APP_ENV=production
APP_KEY=base64:...
APP_URL=https://your-domain.example
FORCE_HTTPS=true

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smartit
DB_USERNAME=smartit
DB_PASSWORD=secret

QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
```

- Ensure `APP_KEY` is set and kept secret. It is used to HMAC agent tokens.
- Use `FORCE_HTTPS=true` in production or rely on `APP_ENV=production` to force schemes.

Database migration and seeding

- Run migrations:

```bash
php artisan migrate
```

- Seed demo/reference data:

```bash
php artisan db:seed
```

Queue setup

- Recommended driver: `redis`. Configure `QUEUE_CONNECTION` in `.env`.
- Start a worker (supervise with systemd or supervisor):

```bash
php artisan queue:work --sleep=3 --tries=3 --timeout=300
```

Scheduler setup

- Add the Laravel scheduler to cron (run every minute):

```cron
* * * * * cd /path/to/SmartIT-ServiceDesk && php artisan schedule:run >> /dev/null 2>&1
```

Agent API details

Base path: `/api/agent`

1) `POST /api/agent/register` — Register an agent

- HTTPS required
- Request JSON body:

```json
{
  "agent_uuid": "string",
  "hostname": "string",
  "serial_number": "string",
  "os_name": "string",
  "os_version": "string",
  "mac_address": "string",
  "ip_address": "string"
}
```

- Response: returns `agent_token` (store securely) and `asset_id` on success. Registration is rate-limited.

2) `POST /api/agent/heartbeat` — Send heartbeat

- Headers: `Authorization: Bearer <agent_token>`
- Body (JSON): includes `agent_uuid`, `cpu_usage`, `memory_usage`, `disk_free_percent`, etc.

3) `POST /api/agent/inventory-sync` — Inventory and software list

- Headers: `Authorization: Bearer <agent_token>`
- Body (JSON): includes `hardware`, `network` and `software` arrays. All inputs validated.

Security for agent API

- HTTPS enforced via `ForceHttps` middleware and `URL::forceScheme('https')` when configured.
- Agent tokens are random (`random_bytes`) and HMAC hashed with `APP_KEY` before storage. Legacy `sha256` tokens are still accepted for compatibility.
- Registration protects against duplicate rapid registrations with a cache-based short lock.
- Failed auth attempts logged and rate-limited.
- Remote command execution fields are explicitly rejected.

Agent installation overview

- Build agent (requires Go installed):

```bash
cd agent
# Linux/macOS
GOOS=linux GOARCH=amd64 go build -o smartit-agent
# Windows (on Windows machine)
go build -o smartit-agent.exe
```

- Install service:

  - Windows: `smartit-agent.exe install --config C:\path\to\config.json` (requires admin)
  - Linux: `./scripts/install_linux.sh /path/to/smartit-agent /path/to/config.json`
  - macOS: `./scripts/install_macos.sh /path/to/smartit-agent /path/to/config.json`

- Configuration sample: `agent/config.sample.json`. Protect config file (0600) and avoid embedding long-lived secrets in public repositories.

User roles

- `Super Admin` — full access (Gate `before` override)
- `Administrator` — manage settings and automation
- `IT Manager` — manage tickets and approvals
- `IT Support Engineer` — work on tickets
- `Asset Manager` — manage assets and warranties
- `End User` — create and view own tickets

Security notes

The following hardening steps have been applied:

1. All API calls require HTTPS.
2. Agent tokens are securely generated and HMAC-hashed with `APP_KEY`.
3. Passwords are hashed; seeders use `bcrypt()` and `User` model casts `password` => `hashed`.
4. API inputs validated using Laravel validation.
5. Rate limiting applied to agent endpoints and failed auth attempts.
6. Admin actions audited to `audit_logs` table via `AuditAdminActions` middleware.
7. CSRF protection enabled for web routes.
8. Role-based access control enforced by `permission` middleware and policies.
9. Duplicate agent registration prevented with short cache TTL (60s).
10. Access to asset/ticket data guarded by permissions and policies.
11. Failed API authentication attempts are logged for monitoring.
12. Remote command execution disabled in this release.

Future enhancement plan

- Token rotation and secure re-enrollment flow
- Mutual TLS (mTLS) option for agent authentication
- SIEM integration for structured audit export
- SSO support (SAML/OAuth2)
- CI pipeline for building and signing agent binaries
- E2E tests for agent API and RBAC enforcement

---

For agent developer notes and helper scripts, see `agent/README.md` and `agent/scripts/`.
