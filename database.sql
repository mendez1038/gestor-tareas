CREATE DATABASE IF NOT EXISTS gestor_tareas;
USE gestor_tareas;

CREATE TABLE IF NOT EXISTS user(
    id INT AUTO_INCREMENT NOT NULL,
    role VARCHAR(50) NOT NULL,
    name VARCHAR(50) NOT NULL,
    surname VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at datetime DEFAULT CURRENT_TIMESTAMP,
    constraint pk_user PRIMARY KEY(id)
) ENGINE=InnoDB;

create table if not exists task(
    id INT AUTO_INCREMENT NOT NULL,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    priority VARCHAR(50) NOT NULL,
    hours INT,
    created_at datetime,
    constraint pk_task PRIMARY KEY(id),
    constraint fk_task_user FOREIGN KEY(user_id) REFERENCES user(id) ON DELETE CASCADE
) ENGINE=InnoDB;


INSERT INTO user (role, name, surname, email, password) VALUES
('admin', 'Admin', 'User', 'admin@example.com', 'password'),
('user', 'Regular', 'User', 'user@example.com', 'password');
INSERT INTO task (user_id, title, content, priority, hours, created_at) VALUES
(1, 'First Task', 'This is the first task content.', 'high', 5, NOW()),
(1, 'Second Task', 'This is the second task content.', 'medium', 3, NOW()),
(2, 'Third Task', 'This is the third task content.', 'low', 2, NOW());