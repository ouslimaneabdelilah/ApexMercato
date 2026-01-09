
CREATE TABLE equipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    budget FLOAT NOT NULL DEFAULT 0,
    manager VARCHAR(255) DEFAULT ''
);


CREATE TABLE joueurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    nationalite VARCHAR(100) NOT NULL,
    role VARCHAR(50) NOT NULL,
    pseudo VARCHAR(50) NOT NULL UNIQUE,
    valeur_marchande FLOAT DEFAULT 0,
    equipe_id INT NULL,
    FOREIGN KEY (equipe_id) REFERENCES equipes(id) ON DELETE SET NULL
);

CREATE TABLE coachs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    nationalite VARCHAR(100) NOT NULL,
    style_coach VARCHAR(100) NOT NULL,
    annee_experience INT DEFAULT 0,
    equipe_id INT NULL,
    FOREIGN KEY (equipe_id) REFERENCES equipes(id) ON DELETE SET NULL
);

CREATE TABLE contrats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uuid VARCHAR(50) NOT NULL UNIQUE,
    date_debut DATE NOT NULL,
    date_end DATE NOT NULL,
    montant FLOAT NOT NULL DEFAULT 0,
    joueur_id INT NULL,
    coach_id INT NULL,
    FOREIGN KEY (joueur_id) REFERENCES joueurs(id) ON DELETE CASCADE,
    FOREIGN KEY (coach_id) REFERENCES coachs(id) ON DELETE CASCADE
);


CREATE TABLE transferts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    joueur_id INT NULL,
    coach_id INT NULL,
    equipe_a INT NOT NULL,
    equipe_b INT NOT NULL,
    montant FLOAT NOT NULL DEFAULT 0,
    date_transfert DATE NOT NULL,
    FOREIGN KEY (joueur_id) REFERENCES joueurs(id) ON DELETE SET NULL,
    FOREIGN KEY (coach_id) REFERENCES coachs(id) ON DELETE SET NULL,
    FOREIGN KEY (equipe_a) REFERENCES equipes(id) ON DELETE CASCADE,
    FOREIGN KEY (equipe_b) REFERENCES equipes(id) ON DELETE CASCADE
);




CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    UNIQUE(email)
);

INSERT INTO users (username, role, password, email) VALUES
('Admin', 'Admin', 'admin123', 'admin@apexmercato.com');

INSERT INTO users (username, role, password, email) VALUES
('Journalist', 'Journalist', 'journalist123', 'journalist@apexmercato.com');
