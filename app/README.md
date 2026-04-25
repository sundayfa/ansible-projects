# vuln-lab — CTF Vulnerable Web App

> **Warning.** This application is *intentionally* vulnerable. Do **not** expose it to the public internet. Run it only in an isolated VM or lab network.

A PHP/Apache blog-style app ("VulnBlog") built for a university CTF exercise. The goal is to chain several web-application vulnerabilities together and ultimately read the flag from inside the web container.

A two-level **hints page** (`/hints.php`) is available; hint passwords are handed out by the instructor — see [docs/WALKTHROUGH.md](docs/WALKTHROUGH.md).

## Quick start

```bash
git clone <this-repo> vuln-lab && cd vuln-lab
./setup.sh
# then open http://localhost:8080
```

Requires: `docker` + the Compose plugin (or `docker-compose`). Tested on Ubuntu 22.04 and Kali.

See [docs/DEPLOY.md](docs/DEPLOY.md) for a step-by-step fresh-VM install.

## Services

| container    | role                                                            |
|--------------|-----------------------------------------------------------------|
| `vuln_web`   | Apache + PHP 8.1 — the vulnerable app (port **8080** → 80)      |
| `vuln_db`    | MySQL 8 — persistent storage                                    |
| `vuln_logger`| Python tailer — reads access/app logs, emits JSON attack alerts |

Watch live attack detections:

```bash
docker compose logs -f logger
```

Alerts are **detect-only** — they never block the request.

## Reset / clean up

```bash
./setup.sh rebuild   # wipe volumes and rebuild
./setup.sh down      # stop containers
```





## Spoilers
Attack chain (intended path)

1. **Register** a regular account and **log in**.
2. Spot the comment in `/dashboard.php` hinting at a `moderator` test account.
3. **Brute-force** the moderator password (it's in the rockyou top-100).
4. In the moderator panel, choose one of two ways to leak `/etc/passwd` and discover the `super_admin` user:
   - **Path traversal** via `profile.php?view=../../../../etc/passwd`, or
   - **XXE** via `import.php` with an external-entity XML payload.
5. Use **error-based SQLi** in `moderator/search.php` (`extractvalue()` trick) to dump the super_admin's password hash (unsalted MD5 of a common word).
6. Crack the hash offline (`hashcat -m 0` + rockyou) and log in as `super_admin`.
7. In the admin panel, achieve **RCE** by either:
   - **Command injection** in `admin/ping.php` (blacklist bypass via `%0a`, `$()`), or
   - **File upload** in `admin/upload.php` (blacklist misses `.phtml` / `.phar` / `.php5`).
8. Read the flag at `/home/super_admin/super-secret.txt`.

