-- فقط برای دیتابیسی که از قبل ساخته شده (یک بار اجرا شود)
USE growmate_db;
ALTER TABLE user_groups ADD invite_code VARCHAR(8) NULL UNIQUE AFTER name;

CREATE TABLE join_requests (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    group_id   INT       NOT NULL,
    user_id    INT       NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (group_id, user_id),
    FOREIGN KEY (group_id) REFERENCES user_groups(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)  REFERENCES users(id)       ON DELETE CASCADE
);
