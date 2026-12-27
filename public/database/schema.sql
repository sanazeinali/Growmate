CREATE DATABASE IF NOT EXISTS growmate_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE growmate_db;

CREATE TABLE users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name  VARCHAR(100) NOT NULL,
    email    VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    is_admin TINYINT(1)   NOT NULL DEFAULT 0
);

CREATE TABLE user_groups (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    owner_user_id INT          NOT NULL,
    name          VARCHAR(100) NOT NULL,
    invite_code   VARCHAR(8)   NULL UNIQUE,
    FOREIGN KEY (owner_user_id) REFERENCES users(id)
);

CREATE TABLE group_members (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    group_id INT NOT NULL,
    user_id  INT NOT NULL,
    role     ENUM('manager','member') NOT NULL DEFAULT 'member',
    UNIQUE (group_id, user_id),
    FOREIGN KEY (group_id) REFERENCES user_groups(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)  REFERENCES users(id)       ON DELETE CASCADE
);

CREATE TABLE goals (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    owner_user_id INT          NOT NULL,
    group_id      INT          NULL,
    title         VARCHAR(200) NOT NULL,
    description   TEXT         NULL,
    start_date    DATE         NULL,
    end_date      DATE         NULL,
    status        ENUM('active','done') NOT NULL DEFAULT 'active',
    FOREIGN KEY (owner_user_id) REFERENCES users(id),
    FOREIGN KEY (group_id)      REFERENCES user_groups(id) ON DELETE CASCADE
);

-- قانون «یا owner_user_id یا group_id» در مدل Task بررسی می‌شود
CREATE TABLE tasks (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    goal_id        INT          NULL,
    parent_task_id INT          NULL,
    owner_user_id  INT          NULL,
    group_id       INT          NULL,
    created_by     INT          NOT NULL,
    title          VARCHAR(200) NOT NULL,
    description    TEXT         NULL,
    status         ENUM('todo','doing','done') NOT NULL DEFAULT 'todo',
    importance     TINYINT      NOT NULL DEFAULT 3,
    urgency        TINYINT      NOT NULL DEFAULT 3,
    due_date       DATE         NULL,
    CHECK (importance BETWEEN 1 AND 5),
    CHECK (urgency BETWEEN 1 AND 5),
    FOREIGN KEY (goal_id)        REFERENCES goals(id)       ON DELETE CASCADE,
    FOREIGN KEY (parent_task_id) REFERENCES tasks(id)       ON DELETE CASCADE,
    FOREIGN KEY (owner_user_id)  REFERENCES users(id),
    FOREIGN KEY (group_id)       REFERENCES user_groups(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by)     REFERENCES users(id)
);

CREATE TABLE task_assignees (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    user_id INT NOT NULL,
    UNIQUE (task_id, user_id),
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- درخواست‌های عضویت با کد دعوت
CREATE TABLE join_requests (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    group_id   INT       NOT NULL,
    user_id    INT       NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (group_id, user_id),
    FOREIGN KEY (group_id) REFERENCES user_groups(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)  REFERENCES users(id)       ON DELETE CASCADE
);
