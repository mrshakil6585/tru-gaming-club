-- TRU Gaming Club Management Portal
-- COMP 3540 Final Project - database script

CREATE DATABASE IF NOT EXISTS tru_gaming_club
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tru_gaming_club;

-- drop in reverse order because of the foreign keys
DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS members;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS users;

-- login accounts
CREATE TABLE users (
  user_id       INT AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin', 'member') NOT NULL DEFAULT 'member',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- club member profiles (one profile per user account)
CREATE TABLE members (
  member_id       INT AUTO_INCREMENT PRIMARY KEY,
  user_id         INT NOT NULL UNIQUE,
  real_name       VARCHAR(100) NOT NULL,
  gamertag        VARCHAR(50)  NOT NULL UNIQUE,
  email           VARCHAR(100) NOT NULL UNIQUE,
  program         VARCHAR(100),
  favorite_game   VARCHAR(100),
  gaming_platform VARCHAR(50),
  join_date       DATE NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- tournaments / game nights
CREATE TABLE events (
  event_id    INT AUTO_INCREMENT PRIMARY KEY,
  event_name  VARCHAR(100) NOT NULL,
  game_title  VARCHAR(100) NOT NULL,
  event_date  DATETIME     NOT NULL,
  location    VARCHAR(100) NOT NULL,
  max_players INT          NOT NULL
);

-- which member signed up for which event
CREATE TABLE registrations (
  registration_id INT AUTO_INCREMENT PRIMARY KEY,
  member_id       INT NOT NULL,
  event_id        INT NOT NULL,
  UNIQUE (member_id, event_id),   -- can't register twice for the same event
  FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
  FOREIGN KEY (event_id)  REFERENCES events(event_id)  ON DELETE CASCADE
);

-- ---------- sample data ----------
-- admin password: Admin@123   member passwords: Member@123
INSERT INTO users (username, password_hash, role) VALUES
('admin',  '$2y$10$bFp2AJOfNylwsKjWdUd4a..m67y/dkp2dKuOvpmhSOEVxP2IoqYAK', 'admin'),
('jdoe',   '$2y$10$MA6.TMzYFyVhqcezxO0GT.F1A/mmf4UKuM1KUDwwZSq4um68scjNC', 'member'),
('asmith', '$2y$10$MA6.TMzYFyVhqcezxO0GT.F1A/mmf4UKuM1KUDwwZSq4um68scjNC', 'member');

INSERT INTO members (user_id, real_name, gamertag, email, program, favorite_game, gaming_platform, join_date) VALUES
(1, 'Club Admin', 'TRU_Admin', 'admin@trugaming.ca', 'Computing Science', 'Valorant', 'PC', '2026-09-01'),
(2, 'John Doe',   'JDizzle',   'jdoe@mytru.ca',      'Computing Science', 'Rocket League', 'PlayStation', '2026-09-10'),
(3, 'Alice Smith','AceSmith',  'asmith@mytru.ca',    'Business',          'Super Smash Bros', 'Nintendo Switch', '2026-09-15');

INSERT INTO events (event_name, game_title, event_date, location, max_players) VALUES
('Winter Valorant Cup',   'Valorant',         '2026-12-12 17:00:00', 'Old Main OM 1345',        10),
('Smash Bros Night',      'Super Smash Bros', '2026-12-18 18:30:00', 'Campus Activity Centre',  16),
('Rocket League 2v2',     'Rocket League',    '2027-01-15 16:00:00', 'House of Learning HL 190', 8);

INSERT INTO registrations (member_id, event_id) VALUES
(2, 1),
(3, 2);