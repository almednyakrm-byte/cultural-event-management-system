CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE فعاليات (
  id INT AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  date DATE NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE مشاركون (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE تذاكر (
  id INT AUTO_INCREMENT,
  event_id INT NOT NULL,
  participant_id INT NOT NULL,
  ticket_number INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (event_id),
  KEY (participant_id),
  FOREIGN KEY (event_id) REFERENCES فعاليات(id),
  FOREIGN KEY (participant_id) REFERENCES مشاركون(id)
);

CREATE TABLE مالية (
  id INT AUTO_INCREMENT,
  event_id INT NOT NULL,
  income DECIMAL(10, 2) NOT NULL,
  expense DECIMAL(10, 2) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (event_id),
  FOREIGN KEY (event_id) REFERENCES فعاليات(id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO فعاليات (title, description, date)
VALUES ('Event 1', 'This is event 1', '2024-01-01');

INSERT INTO مشاركون (name, email, phone)
VALUES ('Participant 1', 'participant1@example.com', '0123456789');

INSERT INTO تذاكر (event_id, participant_id, ticket_number)
VALUES (1, 1, 1);

INSERT INTO مالية (event_id, income, expense)
VALUES (1, 100.00, 50.00);