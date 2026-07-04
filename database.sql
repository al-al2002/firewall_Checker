-- ============================================================
-- ABC Company Firewall Rule Checker
-- Database Schema
-- ============================================================

CREATE DATABASE IF NOT EXISTS firewall_checker;
USE firewall_checker;

-- ------------------------------------------------------------
-- Table: firewall_rules
-- Stores the predefined firewall rules
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS firewall_rules (
    id INT PRIMARY KEY AUTO_INCREMENT,
    port_number INT NOT NULL UNIQUE,
    service_name VARCHAR(50) NOT NULL,
    action ENUM('ALLOW','BLOCK') NOT NULL
);

-- ------------------------------------------------------------
-- Table: firewall_logs
-- Stores a history of every port check performed
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS firewall_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    port_number INT NOT NULL,
    service_name VARCHAR(50) NOT NULL,
    decision ENUM('ALLOW','BLOCK') NOT NULL,
    checked_at DATETIME NOT NULL
);

-- ------------------------------------------------------------
-- Seed data: predefined firewall rules
-- ------------------------------------------------------------
INSERT INTO firewall_rules (port_number, service_name, action) VALUES
(20,  'FTP Data',    'ALLOW'),
(21,  'FTP Control', 'ALLOW'),
(22,  'SSH',         'ALLOW'),
(25,  'SMTP',        'ALLOW'),
(53,  'DNS',         'ALLOW'),
(80,  'HTTP',        'ALLOW'),
(110, 'POP3',        'ALLOW'),
(143, 'IMAP',        'ALLOW'),
(443, 'HTTPS',       'ALLOW');

-- Note: Any port NOT found in this table is treated by the
-- application as "Unknown" service with a BLOCK decision.
