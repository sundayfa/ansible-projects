# Deployment guide

Target: a fresh Linux VM (Ubuntu 22.04 / Debian 12 / Kali). No public-internet exposure.

## 1. Install Docker

### Option A — Kali / Debian (simple, uses the distro packages)

```bash
sudo apt update
sudo apt install -y docker.io docker-compose
sudo systemctl enable --now docker
sudo usermod -aG docker "$USER"
newgrp docker
```

This installs the legacy `docker-compose` v1 binary. `setup.sh` auto-detects it.

### Option B — Ubuntu / any distro (official Docker repo with the `compose` plugin)

```bash
# Ubuntu 22.04/24.04 example — see https://docs.docker.com/engine/install/ for others
sudo apt update
sudo apt install -y ca-certificates curl gnupg
sudo install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | \
    sudo gpg --dearmor -o /etc/apt/keyrings/docker.gpg
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] \
    https://download.docker.com/linux/ubuntu $(lsb_release -cs) stable" | \
    sudo tee /etc/apt/sources.list.d/docker.list
sudo apt update
sudo apt install -y docker-ce docker-ce-cli containerd.io docker-compose-plugin
sudo usermod -aG docker "$USER"
newgrp docker
```

Verify (one of these must work):

```bash
docker version
docker compose version   # Option B
docker-compose version   # Option A
```

## 2. Get the code

```bash
git clone <repo-url> vuln-lab
cd vuln-lab
```

## 3. Configure (optional)

```bash
cp .env.example .env
# Edit .env if you want different DB credentials.
```

## 4. Start

```bash
./setup.sh
```

The script builds three images (`web`, `logger`) and pulls `mysql:8`. First start takes 1-3 min.

## 5. Verify

```bash
curl -sI http://localhost:8080/ | head -1     # expect: HTTP/1.1 200 OK
docker compose ps                              # three services "running"/"healthy"
docker compose logs -f logger                  # attack alerts (empty at rest)
```

Open <http://localhost:8080> in the host browser.

## 6. Port exposure (for the teacher's server)

The lab listens on `0.0.0.0:8080`. On the teacher's network, leave it **firewalled to the internal LAN only**. To change the host port edit `docker-compose.yml` (`ports: "8080:80"`).

## 7. Reset between teams

```bash
./setup.sh rebuild
```

Volumes (`db_data`, `uploads`) are recreated, so every team starts with identical state. Apache logs live in `./logs/apache/` on the host (see §9).

## 8. Shutdown

```bash
./setup.sh down
```

## 9. Where to watch the logs

Apache `access.log` / `error.log` and the app's `app.log` / `alerts.log` are **bind-mounted** to the host (not Docker-managed volumes), so SOC/Blue team can tail them directly without entering a container:

```bash
tail -f vuln-lab/logs/apache/access.log
tail -f vuln-lab/logs/apache/error.log
tail -f vuln-lab/logs/apache/app.log
tail -f vuln-lab/logs/apache/alerts.log
```

`setup.sh` also creates a symlink `/var/log/apache -> <project>/logs/apache` for SOC operators who expect the conventional path:

```bash
tail -f /var/log/apache/access.log
```

(Requires `sudo`; if that step fails on first run you can do it manually: `sudo ln -sfn "$(pwd)/logs/apache" /var/log/apache`.)
