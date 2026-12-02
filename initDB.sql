CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    email TEXT NOT NULL CHECK (length(email) <= 254 AND position("@" in email) > 1),
    password_hash TEXT NOT NULL,
    verified_status BOOLEAN NOT NULL DEFAULT FALSE
);

CREATE UNIQUE INDEX IF NOT EXISTS idx_unique_email ON users (LOWER(email));

CREATE TABLE IF NOT EXISTS capsules (
    id SERIAL PRIMARY KEY,
    owner_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
    title VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    open_date TIMESTAMPTZ NOT NULL,
    status text NOT NULL,
    created_date TIMESTAMPTZ NOT NULL,
    sealed_date TIMESTAMPTZ
);

CREATE INDEX IF NOT EXISTS idx_capsules_owner_id ON capsules(owner_id);
CREATE INDEX IF NOT EXISTS idx_capsules_open_date_status ON capsules(open_date, status);

CREATE TABLE IF NOT EXISTS capsule_attachments (
    id SERIAL PRIMARY KEY,
    capsule_id INTEGER REFERENCES capsules(id) ON DELETE CASCADE,
    type TEXT NOT NULL,
    path TEXT NOT NULL,
    size BIGINT NOT NULL CHECK (size >= 0)
);

CREATE INDEX IF NOT EXISTS idx_attachments_capsule_id ON capsule_attachments(capsule_id);

CREATE TABLE IF NOT EXISTS recipients (
    id SERIAL PRIMARY KEY,
    capsule_id INTEGER REFERENCES capsules(id) ON DELETE CASCADE,
    email TEXT NOT NULL CHECK (length(email) <= 254 AND position("@" in email) > 1),
    delivered_at TIMESTAMPTZ
);

CREATE INDEX IF NOT EXISTS idx_recipients_capsule_id ON recipients(capsule_id);

CREATE TABLE IF NOT EXISTS delivery_log (
    id SERIAL PRIMARY KEY,
    capsule_id INTEGER REFERENCES capsules(id) ON DELETE CASCADE,
    recipient_id INTEGER REFERENCES recipients(id) ON DELETE CASCADE,
    status TEXT NOT NULL,
    attempted_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    error_message TEXT
);

CREATE INDEX IF NOT EXISTS idx_delivery_log_capsule_id ON delivery_log(capsule_id);
CREATE INDEX IF NOT EXISTS idx_delivery_log_status ON delivery_log(status);