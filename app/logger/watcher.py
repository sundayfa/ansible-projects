#!/usr/bin/env python3
"""Detect-only attack watcher. Tails access.log and app.log, emits JSON alerts."""
import json
import os
import re
import sys
import time
import urllib.parse
from collections import defaultdict, deque
from datetime import datetime, timezone
from pathlib import Path

import yaml

LOG_DIR = Path("/var/log/vulnlab")
ALERTS = LOG_DIR / "alerts.log"
RULES_FILE = Path("/app/rules.yaml")

BRUTEFORCE_WINDOW_SEC = 60
BRUTEFORCE_THRESHOLD = 15  # failed logins from one IP in the window


def load_rules():
    raw = yaml.safe_load(RULES_FILE.read_text())
    compiled = []
    for r in raw.get("rules", []):
        compiled.append((r["name"], r.get("severity", "medium"),
                         re.compile(r["pattern"], re.IGNORECASE)))
    return compiled


def emit(alert: dict):
    alert["ts"] = datetime.now(timezone.utc).isoformat()
    line = json.dumps(alert, ensure_ascii=False)
    print(line, flush=True)
    try:
        with ALERTS.open("a") as f:
            f.write(line + "\n")
    except OSError as e:
        print(f"!! cannot write alerts.log: {e}", file=sys.stderr, flush=True)


def tail(path: Path):
    """Generator yielding new lines as they arrive; waits for file to exist."""
    while not path.exists():
        time.sleep(1)
    with path.open("r", errors="replace") as f:
        f.seek(0, os.SEEK_END)
        while True:
            line = f.readline()
            if not line:
                time.sleep(0.3)
                continue
            yield line.rstrip("\n")


def scan_line(source: str, line: str, rules):
    # URL-decode to catch %2e%2e etc.
    try:
        decoded = urllib.parse.unquote_plus(line)
    except Exception:
        decoded = line
    haystack = line + "\n" + decoded
    hits = []
    for name, severity, pattern in rules:
        if pattern.search(haystack):
            hits.append((name, severity))
    return hits


def parse_access_ip(line: str) -> str:
    # combined log format: IP - - [date] "METHOD URI HTTP/x" status bytes ...
    return line.split(" ", 1)[0] if line else "-"


def watch(path: Path, source: str, rules, bruteforce):
    for raw in tail(path):
        hits = scan_line(source, raw, rules)
        for name, severity in hits:
            emit({
                "type": "rule_match",
                "rule": name,
                "severity": severity,
                "source": source,
                "line": raw[:500],
            })
        if source == "app" and '"event":"login.fail"' in raw:
            try:
                obj = json.loads(raw)
                ip = obj.get("ip", "-")
                now = time.time()
                dq = bruteforce[ip]
                dq.append(now)
                while dq and now - dq[0] > BRUTEFORCE_WINDOW_SEC:
                    dq.popleft()
                if len(dq) >= BRUTEFORCE_THRESHOLD:
                    emit({
                        "type": "bruteforce",
                        "severity": "high",
                        "source": "app",
                        "ip": ip,
                        "failed_in_window": len(dq),
                        "window_sec": BRUTEFORCE_WINDOW_SEC,
                    })
                    dq.clear()
            except Exception:
                pass


def main():
    rules = load_rules()
    emit({"type": "startup", "rules": [r[0] for r in rules]})
    bruteforce = defaultdict(lambda: deque())
    import threading
    targets = [
        (LOG_DIR / "access.log", "access"),
        (LOG_DIR / "app.log", "app"),
        (LOG_DIR / "error.log", "error"),
    ]
    threads = []
    for p, s in targets:
        t = threading.Thread(target=watch, args=(p, s, rules, bruteforce), daemon=True)
        t.start()
        threads.append(t)
    for t in threads:
        t.join()


if __name__ == "__main__":
    main()
