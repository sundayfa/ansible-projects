#!/usr/bin/env bash
# One-shot bootstrap for vuln-lab.
# Usage: ./setup.sh           -> build + up
#        ./setup.sh rebuild   -> down -v + build + up
#        ./setup.sh down      -> stop
set -euo pipefail

cd "$(dirname "$0")"

need() { command -v "$1" >/dev/null 2>&1 || { echo "[-] '$1' is required."; exit 1; }; }

need docker

if docker compose version >/dev/null 2>&1; then
    DC="docker compose"
elif command -v docker-compose >/dev/null 2>&1; then
    DC="docker-compose"
else
    echo "[-] Docker Compose plugin or docker-compose not found."
    exit 1
fi

[ -f .env ] || cp .env.example .env

# Host-side log directory (bind-mounted into web + logger containers).
# www-data inside the container runs as UID 33 — use 0777 so it can write
# regardless of host uid. Also expose it under /var/log/apache for SOC.
mkdir -p ./logs/apache
chmod 777 ./logs/apache
if [ ! -e /var/log/apache ]; then
    sudo ln -sfn "$(pwd)/logs/apache" /var/log/apache 2>/dev/null || \
        echo "[!] Could not symlink /var/log/apache -> $(pwd)/logs/apache (run manually if needed)."
fi

case "${1:-up}" in
    down)     $DC down ;;
    rebuild)  $DC down -v; $DC up -d --build ;;
    up|*)     $DC up -d --build ;;
esac

echo
echo "[+] Containers:"
$DC ps
echo
echo "[+] Web:       http://localhost:8080"
echo "[+] Logs:      $DC logs -f logger    (attack alerts)"
echo "[+] Apache:    ./logs/apache/ (or /var/log/apache if symlinked)"
echo "[+] DB CLI:    $DC exec db mysql -uroot -p\$DB_ROOT_PASS vulnlab"
