-- 005: Create login credentials for existing agents
-- Default password for all agents: agent123
-- Run after 003_paniid.sql
-- Idempotent: safe to re-run (existing rows are left intact).

-- 1. Create a user account for each agent
INSERT INTO users
(
    user_email,
    user_username,
    user_password,
    user_role
)
VALUES
(
    'jelbier@email.com',
    'bibing',
    '$2y$10$0u4Y6A9LA21mddM24brl8OSlYHjxlCd5iQR0Lwna5r1LoCQ41tdeG',
    'user'
),
(
    'junbers@email.com',
    'junber',
    '$2y$10$0u4Y6A9LA21mddM24brl8OSlYHjxlCd5iQR0Lwna5r1LoCQ41tdeG',
    'user'
),
(
    'matt@email.com',
    'mattdong',
    '$2y$10$0u4Y6A9LA21mddM24brl8OSlYHjxlCd5iQR0Lwna5r1LoCQ41tdeG',
    'user'
),
(
    'jv@email.com',
    'jv',
    '$2y$10$0u4Y6A9LA21mddM24brl8OSlYHjxlCd5iQR0Lwna5r1LoCQ41tdeG',
    'user'
),
(
    'neric@gmail.com',
    'neric',
    '$2y$10$0u4Y6A9LA21mddM24brl8OSlYHjxlCd5iQR0Lwna5r1LoCQ41tdeG',
    'user'
),
(
    'ajadja@gmail.com',
    'gankris',
    '$2y$10$0u4Y6A9LA21mddM24brl8OSlYHjxlCd5iQR0Lwna5r1LoCQ41tdeG',
    'user'
)
ON DUPLICATE KEY UPDATE
    user_username = VALUES(user_username);

-- 2. Link each agent to its user account
UPDATE agents a
JOIN users u ON u.user_email = a.agent_email
SET a.user_id = u.user_id
WHERE a.user_id IS NULL;