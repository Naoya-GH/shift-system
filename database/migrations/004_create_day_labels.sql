CREATE TABLE IF NOT EXISTS day_labels (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    work_date  TEXT NOT NULL,
    type       TEXT NOT NULL CHECK (type IN ('lunch', 'obanzai', 'custom')),
    label      TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (work_date, type)
);
