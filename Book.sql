CREATE TABLE Book (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    publication_date DATE,
    language VARCHAR(100),
    status BOOLEAN DEFAULT 1,
    number_of_copies INT DEFAULT 0,
    categorie_id INT,
    FOREIGN KEY (categorie_id) REFERENCES category(id)
);
