-- База данных: Социальный фонд РФ (учебный проект)
-- Создана для производственной практики

-- Таблица: Граждане
CREATE TABLE citizens (
    citizen_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(255) NOT NULL,
    snils CHAR(14) UNIQUE NOT NULL, -- формат: 123-456-789 00
    birth_date DATE NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100)
);

-- Таблица: Типы пособий
CREATE TABLE benefit_types (
    benefit_id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(20) UNIQUE NOT NULL, -- child, pension и т.д.
    name VARCHAR(255) NOT NULL,
    description TEXT
);

-- Таблица: Заявки
CREATE TABLE applications (
    application_id INT PRIMARY KEY AUTO_INCREMENT,
    citizen_id INT NOT NULL,
    benefit_id INT NOT NULL,
    status ENUM('подана', 'в обработке', 'одобрена', 'отклонена') DEFAULT 'подана',
    submit_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (citizen_id) REFERENCES citizens(citizen_id) ON DELETE CASCADE,
    FOREIGN KEY (benefit_id) REFERENCES benefit_types(benefit_id)
);

-- Пример данных
INSERT INTO benefit_types (code, name, description) VALUES
('child', 'Единое детское пособие', 'Для семей с детьми от 0 до 17 лет'),
('pension', 'Пенсия', 'Страховая и социальная пенсия'),
('pre-pension', 'Льготы предпенсионерам', 'Гарантии за 5 лет до пенсии'),
('social', 'Меры соцподдержки', 'Для инвалидов, ветеранов и др.'),
('volunteer', 'Выплаты волонтёрам', 'За участие в гуманитарных миссиях');