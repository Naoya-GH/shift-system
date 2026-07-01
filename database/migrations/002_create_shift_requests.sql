CREATE TABLE IF NOT EXISTS shift_requests (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER NOT NULL REFERENCES users(id),
    work_date  TEXT NOT NULL,
    status     TEXT NOT NULL CHECK (status IN ('ok', 'maybe', 'ng')),
    memo       TEXT NOT NULL DEFAULT '',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (user_id, work_date)
);
