# Nginx Proxy (optional — for future multi-site use)

The church app runs standalone on port 80. You do not need this proxy.

## When to use this

Only when you have **two or more sites** and need to route by domain name.
Until then, keep it simple: each app publishes its own port.

## Current setup

| Site            | Port | URL                        |
|-----------------|------|----------------------------|
| Church web app  | 80   | http://YOUR_SERVER_IP/     |
| Future site 2   | 8080 | http://YOUR_SERVER_IP:8080 |
| Future site 3   | 8081 | http://YOUR_SERVER_IP:8081 |

## When you get a domain

Point the DNS A record to your server IP, then either:

**Option A (simple):** Keep each app on its own port and use a cheap
load-balancer / Nginx proxy to route domain → port. The config files
in `sites-available/` are templates for that.

**Option B (proper):** Spin up this proxy stack, move all apps off
published ports, and add `server_name your.domain.com;` blocks.
