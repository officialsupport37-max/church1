-- Church Web Application SQLite Schema
-- All tables use IF NOT EXISTS for safe re-runs

-- Admin users
CREATE TABLE IF NOT EXISTS admin_users (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    username    TEXT    NOT NULL UNIQUE,
    email       TEXT    NOT NULL UNIQUE,
    password    TEXT    NOT NULL,           -- bcrypt hash
    created_at  TEXT    NOT NULL DEFAULT (datetime('now'))
);

-- Site settings (single row, id always = 1)
CREATE TABLE IF NOT EXISTS site_settings (
    id              INTEGER PRIMARY KEY DEFAULT 1,
    church_name     TEXT    NOT NULL DEFAULT 'My Church',
    tagline         TEXT,
    contact_email   TEXT,
    contact_phone   TEXT,
    address         TEXT,
    maps_embed      TEXT,
    logo_path       TEXT,
    facebook_url    TEXT,
    twitter_url     TEXT,
    instagram_url   TEXT,
    youtube_url     TEXT,
    history_text    TEXT,
    mission_text    TEXT,
    vision_text     TEXT,
    youtube_live_url TEXT,
    tiktok_live_url  TEXT,
    google_meet_url  TEXT,
    updated_at      TEXT    NOT NULL DEFAULT (datetime('now'))
);

-- Sermons
CREATE TABLE IF NOT EXISTS sermons (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    title           TEXT    NOT NULL,
    slug            TEXT    NOT NULL UNIQUE,
    preacher        TEXT    NOT NULL,
    sermon_date     TEXT    NOT NULL,       -- ISO 8601 date string
    description     TEXT,
    youtube_url     TEXT,
    audio_path      TEXT,                   -- relative path in storage/uploads/sermons/
    created_at      TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at      TEXT    NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX IF NOT EXISTS idx_sermons_date ON sermons(sermon_date DESC);
CREATE INDEX IF NOT EXISTS idx_sermons_slug ON sermons(slug);

-- Events
CREATE TABLE IF NOT EXISTS events (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    title           TEXT    NOT NULL,
    slug            TEXT    NOT NULL UNIQUE,
    event_date      TEXT    NOT NULL,       -- ISO 8601 date string
    event_time      TEXT,
    location        TEXT,
    description     TEXT,
    created_at      TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at      TEXT    NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX IF NOT EXISTS idx_events_date ON events(event_date);

-- Announcements
CREATE TABLE IF NOT EXISTS announcements (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    title           TEXT    NOT NULL,
    body            TEXT    NOT NULL,
    is_important    INTEGER NOT NULL DEFAULT 0,  -- 0 = normal, 1 = important
    published_at    TEXT    NOT NULL,
    created_at      TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at      TEXT    NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX IF NOT EXISTS idx_announcements_published ON announcements(published_at DESC);

-- Gallery items
CREATE TABLE IF NOT EXISTS gallery_items (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    type            TEXT    NOT NULL CHECK(type IN ('image','video')),
    file_path       TEXT,                   -- for images: relative path in storage/uploads/gallery/
    embed_url       TEXT,                   -- for videos: YouTube/Vimeo embed URL
    caption         TEXT,
    created_at      TEXT    NOT NULL DEFAULT (datetime('now'))
);

-- Blog articles
CREATE TABLE IF NOT EXISTS blog_articles (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    title           TEXT    NOT NULL,
    slug            TEXT    NOT NULL UNIQUE,
    content         TEXT    NOT NULL,
    author          TEXT    NOT NULL,
    status          TEXT    NOT NULL DEFAULT 'draft' CHECK(status IN ('draft','published')),
    published_at    TEXT,
    created_at      TEXT    NOT NULL DEFAULT (datetime('now')),
    updated_at      TEXT    NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX IF NOT EXISTS idx_blog_status_date ON blog_articles(status, published_at DESC);
CREATE INDEX IF NOT EXISTS idx_blog_slug ON blog_articles(slug);

-- Contact messages
CREATE TABLE IF NOT EXISTS contact_messages (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    name            TEXT    NOT NULL,
    email           TEXT    NOT NULL,
    message         TEXT    NOT NULL,
    is_read         INTEGER NOT NULL DEFAULT 0,
    submitted_at    TEXT    NOT NULL DEFAULT (datetime('now'))
);

-- Donations
CREATE TABLE IF NOT EXISTS donations (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    name            TEXT    NOT NULL,
    email           TEXT    NOT NULL,
    amount          REAL    NOT NULL CHECK(amount > 0),
    submitted_at    TEXT    NOT NULL DEFAULT (datetime('now'))
);

-- Leadership team members
CREATE TABLE IF NOT EXISTS leadership_members (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    name            TEXT    NOT NULL,
    title           TEXT    NOT NULL,
    biography       TEXT,
    photo_path      TEXT,
    sort_order      INTEGER NOT NULL DEFAULT 0,
    created_at      TEXT    NOT NULL DEFAULT (datetime('now'))
);

-- Rate limiting (login attempts)
CREATE TABLE IF NOT EXISTS rate_limits (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    key             TEXT    NOT NULL UNIQUE,  -- e.g. 'login:username'
    attempts        INTEGER NOT NULL DEFAULT 0,
    locked_until    TEXT,                     -- NULL if not locked
    last_attempt    TEXT    NOT NULL DEFAULT (datetime('now'))
);

-- Prayer requests
CREATE TABLE IF NOT EXISTS prayer_requests (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    name        TEXT    NOT NULL,
    email       TEXT,
    phone       TEXT,
    request     TEXT    NOT NULL,
    is_private  INTEGER NOT NULL DEFAULT 0,
    is_read     INTEGER NOT NULL DEFAULT 0,
    submitted_at TEXT   NOT NULL DEFAULT (datetime('now'))
);
