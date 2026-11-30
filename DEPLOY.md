# Church Web App — Deployment Guide

A complete guide to deploying this PHP app on a Linux server using Docker + Nginx reverse proxy.  
No domain required to get started — you access the site by IP + path prefix until you buy one.

---

## Repository layout

```
GOD/                              ← git repository root
├── GOD/
│   └── church-web-app/           ← the PHP application
│       ├── Dockerfile
│       ├── docker-compose.yml
│       ├── docker/
│       │   ├── entrypoint.sh
│       │   ├── nginx/church.conf
│       │   └── php/www.conf + php.ini
│       └── storage/database/
│           ├── schema.sql
│           ├── seed.php
│           └── reset_admin_password.php
└── nginx-proxy/                  ← global reverse proxy (deploy once)
    ├── docker-compose.yml
    ├── nginx.conf
    └── sites-available/
        ├── church.conf
        └── site2-template.conf
```

---

## 1 — Server prerequisites

Install these on any Ubuntu / Debian / Alma Linux server:

```bash
# Docker Engine
curl -fsSL https://get.docker.com | sh
sudo usermod -aG docker $USER   # log out + back in after this

# Docker Compose plugin (included in Docker Engine >= 24)
docker compose version          # verify

# Git
sudo apt install git -y         # or: sudo dnf install git -y
```

---

## 1b — Push to GitHub (first time, from your local machine)

```bash
# From your Windows machine where this code lives:
cd "C:\Users\ADMIN\Desktop\GOD"

# Add GitHub remote (create the repo on github.com first, then:)
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO.git
git push -u origin main
```

---

## 2 — Clone the repository

```bash
# Pick a sensible location
sudo mkdir -p /opt/apps
sudo chown $USER:$USER /opt/apps
cd /opt/apps

git clone https://github.com/YOUR_USERNAME/YOUR_REPO.git church
cd church
```

---

## 3 — Deploy the global Nginx proxy (once per server)

This proxy runs on ports 80 and 443 and routes traffic to every app you deploy.

```bash
cd /opt/apps/church/nginx-proxy

# 1. Start the proxy
docker compose up -d

# 2. Verify
docker ps | grep nginx_proxy
curl http://localhost/health
```

The proxy creates a Docker network called **proxy_net**.  
Every app container joins this network so the proxy can reach its PHP-FPM.

---

## 4 — Deploy the Church Web App

```bash
cd /opt/apps/church/GOD/church-web-app

# 1. Create your .env file
cp .env.example .env
nano .env
```

Minimum values to set in `.env`:

```dotenv
APP_ENV=production
APP_URL=http://YOUR_SERVER_IP/church

# Generate a secret: openssl rand -hex 32
SESSION_SECRET=paste-a-64-char-hex-string-here

# Set to 1 once you have HTTPS
HTTPS_PROXY=0
```

```bash
# 2. Build the Docker image
docker compose build

# 3. Start the app (joins proxy_net automatically)
docker compose up -d

# 4. Verify the app container is running
docker ps | grep church_app
docker logs church_app --tail 30
```

The first time the container starts the entrypoint script bootstraps the SQLite database and creates:
- **Username:** `admin`
- **Password:** `admin123` ← **change this immediately** at `/church/admin/login`

---

## 5 — Enable the proxy site

```bash
cd /opt/apps/church/nginx-proxy

# Symlink the church site config into sites-enabled
ln -s ../sites-available/church.conf sites-enabled/church.conf

# Reload Nginx without downtime
docker compose exec nginx_proxy nginx -t          # test config
docker compose exec nginx_proxy nginx -s reload   # apply
```

Your site is now live at:  
`http://YOUR_SERVER_IP/church/`  
`http://YOUR_SERVER_IP/church/admin/login`

---

## 6 — Admin login

| Field    | Value       |
|----------|-------------|
| URL      | `http://YOUR_SERVER_IP/church/admin/login` |
| Username | `admin`     |
| Password | `admin123`  |

**Change the password immediately** after first login (Admin → Settings → Change Password), or run:

```bash
docker exec -it church_app php storage/database/reset_admin_password.php
```

---

## 7 — Adding a second site (no domain needed)

1. Copy the template:
   ```bash
   cd /opt/apps/church/nginx-proxy
   cp sites-available/site2-template.conf sites-available/mysite.conf
   ```

2. Edit `sites-available/mysite.conf`:
   - Replace `SITE_app` with your new app's `container_name`
   - Replace `SITE_PREFIX` with your chosen path prefix (e.g. `mysite`)

3. Enable it:
   ```bash
   ln -s ../sites-available/mysite.conf sites-enabled/mysite.conf
   docker compose exec nginx_proxy nginx -s reload
   ```

4. Deploy the new app the same way as step 4, making sure its `docker-compose.yml` also joins `proxy_net`.

---

## 8 — Adding a domain (future)

When you buy a domain, say `church.example.com`:

1. Point the domain's A record to your server IP.

2. Edit `nginx-proxy/sites-available/church.conf`:
   - Change `server_name _;` to `server_name church.example.com www.church.example.com;`
   - Remove the `/church/` prefix rewrite block (or keep it as an alias)

3. Update `.env`:
   ```dotenv
   APP_URL=https://church.example.com
   HTTPS_PROXY=1
   ```

4. Get a free SSL certificate:
   ```bash
   # Install certbot on the host (not inside Docker)
   sudo apt install certbot -y

   # Stop the proxy temporarily, get cert, restart
   docker compose -f /opt/apps/church/nginx-proxy/docker-compose.yml stop
   sudo certbot certonly --standalone -d church.example.com
   docker compose -f /opt/apps/church/nginx-proxy/docker-compose.yml start
   ```

5. Copy certs to the proxy's ssl folder:
   ```bash
   sudo cp /etc/letsencrypt/live/church.example.com/fullchain.pem \
           /opt/apps/church/nginx-proxy/ssl/church.example.com.crt
   sudo cp /etc/letsencrypt/live/church.example.com/privkey.pem \
           /opt/apps/church/nginx-proxy/ssl/church.example.com.key
   ```

6. Uncomment the HTTPS server block in `church.conf` and reload.

---

## 9 — Useful commands

```bash
# View app logs
docker logs church_app -f

# Restart app after a git pull + rebuild
cd /opt/apps/church/GOD/church-web-app
git pull
docker compose build --no-cache
docker compose up -d

# Open a shell inside the app container
docker exec -it church_app sh

# Reset admin password
docker exec -it church_app php storage/database/reset_admin_password.php

# Back up the database
docker cp church_app:/var/www/html/storage/database/church.db ./church_$(date +%Y%m%d).db

# View the SQLite database interactively
docker exec -it church_app sqlite3 storage/database/church.db
```

---

## 10 — Updating the app

```bash
cd /opt/apps/church
git pull

cd GOD/church-web-app
docker compose build
docker compose up -d        # zero-downtime restart (old container stops, new starts)
```

> The SQLite database, uploads, and logs live in Docker **named volumes**, so they survive `docker compose down` and image rebuilds. Only `docker compose down -v` would delete them.

---

## Architecture diagram

```
Internet
   │
   ▼ :80 / :443
┌─────────────────────────────────┐
│   nginx_proxy container         │
│   (network: proxy_net)          │
│                                 │
│  /church/* → church_app:9000    │
│  /site2/*  → site2_app:9000     │
│  domain.com → ...               │
└─────────────────────────────────┘
         │                │
         ▼ fastcgi         ▼ fastcgi
   ┌──────────┐      ┌──────────┐
   │church_app│      │ site2_app│
   │ PHP-FPM  │      │ PHP-FPM  │
   │ :9000    │      │ :9000    │
   └──────────┘      └──────────┘
         │
    SQLite (volume)
    Uploads (volume)
```
