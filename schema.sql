-- Entrance Examination System - Cloudflare D1 (SQLite) Schema
-- Note: Cloudflare D1 manages transactions automatically; do not use BEGIN TRANSACTION / COMMIT.

PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS tbl_admin (
  adminId INTEGER PRIMARY KEY AUTOINCREMENT,
  adminUser TEXT NOT NULL UNIQUE,
  adminPass TEXT NOT NULL,
  role TEXT NOT NULL DEFAULT 'admin' CHECK (role IN ('admin', 'staff')),
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS tbl_user (
  userid INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  username TEXT NOT NULL UNIQUE,
  password TEXT NOT NULL,
  email TEXT NOT NULL UNIQUE,
  role TEXT NOT NULL DEFAULT 'student' CHECK (role IN ('student')),
  status INTEGER NOT NULL DEFAULT 0 CHECK (status IN (0, 1)),
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS tbl_ques (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  quesNo INTEGER NOT NULL UNIQUE CHECK (quesNo > 0),
  ques TEXT NOT NULL,
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS tbl_ans (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  quesNo INTEGER NOT NULL,
  rightAns INTEGER NOT NULL DEFAULT 0 CHECK (rightAns IN (0, 1)),
  ans TEXT NOT NULL,
  UNIQUE (quesNo, ans),
  FOREIGN KEY (quesNo) REFERENCES tbl_ques(quesNo) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tbl_exam_results (
  resultId INTEGER PRIMARY KEY AUTOINCREMENT,
  userid INTEGER NOT NULL,
  score INTEGER NOT NULL CHECK (score >= 0),
  total_questions INTEGER NOT NULL CHECK (total_questions > 0),
  percentage REAL NOT NULL CHECK (percentage >= 0 AND percentage <= 100),
  submitted_at TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (userid) REFERENCES tbl_user(userid) ON DELETE CASCADE
);

CREATE INDEX IF NOT EXISTS idx_tbl_ans_quesNo ON tbl_ans(quesNo);
CREATE INDEX IF NOT EXISTS idx_tbl_user_email ON tbl_user(email);
CREATE INDEX IF NOT EXISTS idx_tbl_user_status ON tbl_user(status);
CREATE INDEX IF NOT EXISTS idx_tbl_exam_results_userid ON tbl_exam_results(userid, submitted_at);

-- Seed Admin Account (admin / Admin@123)
INSERT OR IGNORE INTO tbl_admin (adminId, adminUser, adminPass, role, created_at)
VALUES (1, 'admin', '$2y$10$AvqeGGgaiJOk5OwHWT0akOWmDTK6K.JHWdnzLdNOItnnW/HnN.v6e', 'admin', '2026-12-29 09:00:00');

-- Seed Student Accounts (Student@123)
INSERT OR IGNORE INTO tbl_user (userid, name, username, password, email, role, status, created_at) VALUES
(1, 'Noyon Ahmed', 'noyon', '$2y$10$OoEtbSKL2ei3RtR1jTEyRu/S3KkFyH/T0ewkibkanQiYEyMzp1eb6', 'noyon@gmail.com', 'student', 0, '2026-12-29 09:15:00'),
(2, 'Nayem Howlader', 'nayem', '$2y$10$OoEtbSKL2ei3RtR1jTEyRu/S3KkFyH/T0ewkibkanQiYEyMzp1eb6', 'nayem@gmail.com', 'student', 1, '2026-12-29 09:20:00');

-- Seed Entrance Exam Questions
INSERT OR IGNORE INTO tbl_ques (id, quesNo, ques, created_at) VALUES
(1, 1, 'Which of the following does not apply to external styles?', '2026-12-29 09:30:00'),
(2, 2, 'Which of the following is not a valid text-decoration option?', '2026-12-29 09:30:00'),
(3, 3, 'Which of the following is not a valid property of an aural style sheet?', '2026-12-29 09:30:00'),
(4, 4, 'Which element property is required to define internal styles?', '2026-12-29 09:30:00'),
(5, 5, 'What is the initial value of the marquee speed property?', '2026-12-29 09:30:00'),
(6, 6, 'The core of the Spring framework is based on the principle of', '2026-12-29 09:30:00');

-- Seed Answer Options
INSERT OR IGNORE INTO tbl_ans (id, quesNo, rightAns, ans) VALUES
(1, 1, 0, 'Clean separation of design & content'),
(2, 1, 0, 'Minimal code duplication'),
(3, 1, 1, 'Highest priority'),
(4, 1, 0, 'Reduces page download time'),
(5, 2, 0, 'text-decoration: line-through'),
(6, 2, 1, 'text-decoration: in-line'),
(7, 2, 0, 'text-decoration: overline'),
(8, 2, 0, 'text-decoration: underline'),
(9, 3, 0, 'Cue'),
(10, 3, 0, 'Voice-family'),
(11, 3, 1, 'Load'),
(12, 3, 0, 'Speak'),
(13, 4, 0, 'Class'),
(14, 4, 1, 'Style'),
(15, 4, 0, 'Span'),
(16, 4, 0, 'Link'),
(17, 5, 0, 'Slow'),
(18, 5, 1, 'Normal'),
(19, 5, 0, 'Fast'),
(20, 5, 0, 'None'),
(21, 6, 0, 'DoC'),
(22, 6, 0, 'JNDI'),
(23, 6, 1, 'IoC'),
(24, 6, 0, 'XML');

-- Seed Sample Exam Attempt (current/future timeframe)
INSERT OR IGNORE INTO tbl_exam_results (resultId, userid, score, total_questions, percentage, submitted_at)
VALUES (1, 1, 5, 6, 83.33, '2026-12-29 10:00:00');
