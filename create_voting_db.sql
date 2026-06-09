-- Create and populate database for Online Voting System
CREATE DATABASE IF NOT EXISTS online_voting_system;
USE online_voting_system;

-- Voters table
CREATE TABLE IF NOT EXISTS voters (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    national_id VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    verified TINYINT(1) DEFAULT 0,
    has_voted TINYINT(1) DEFAULT 0,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Candidates table
CREATE TABLE IF NOT EXISTS candidates (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    party VARCHAR(100) DEFAULT NULL,
    manifesto TEXT DEFAULT NULL,
    votes_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Votes table
CREATE TABLE IF NOT EXISTS votes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    voter_id INT NOT NULL,
    candidate_id INT NOT NULL,
    voted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_vote_per_voter (voter_id),
    FOREIGN KEY (voter_id) REFERENCES voters(id) ON DELETE CASCADE,
    FOREIGN KEY (candidate_id) REFERENCES candidates(id) ON DELETE CASCADE
);

-- Sample admin user (optional)
CREATE TABLE IF NOT EXISTS admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

INSERT INTO admin_users (username, password, email)
SELECT 'admin', SHA2('admin123',256), 'admin@example.com'
WHERE NOT EXISTS (SELECT 1 FROM admin_users WHERE username='admin');

-- Sample candidates
INSERT INTO candidates (name, party, manifesto)
SELECT 'Amina Mwinyi', 'Team A', 'Nataka kuendeleza huduma bora za umma.'
WHERE NOT EXISTS (SELECT 1 FROM candidates WHERE name='Amina Mwinyi');

INSERT INTO candidates (name, party, manifesto)
SELECT 'Juma Kileo', 'Team B', 'Nitahakikisha uwazi na ushirikishwaji wa vijana.'
WHERE NOT EXISTS (SELECT 1 FROM candidates WHERE name='Juma Kileo');

-- Sample voters
INSERT INTO voters (full_name, national_id, email, password, verified)
SELECT 'Maria John', 'T123456789', 'maria@example.com', SHA2('password123',256), 1
WHERE NOT EXISTS (SELECT 1 FROM voters WHERE national_id='T123456789');

INSERT INTO voters (full_name, national_id, email, password, verified)
SELECT 'Samwel Peter', 'T987654321', 'samwel@example.com', SHA2('password123',256), 1
WHERE NOT EXISTS (SELECT 1 FROM voters WHERE national_id='T987654321');
