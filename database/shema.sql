CREATE  DATABASE  espace_membre;

USE espace_membre;

CREATE  TABLE  formations(
    id_formation INT PRIMARY KEY AUTO_INCREMENT,
    nom_formation VARCHAR(50) NOT NULL UNIQUE,
    total_members INT DEFAULT 0
);
CREATE TABLE  Members(
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE ,
    password VARCHAR(250) NOT NULL,
    id_formation INT NOT NULL ,
    FOREIGN KEY(id_formation) REFERENCES formations (id_formation)
);

CREATE  TABLE connexion(
    id_membre INT NOT NULL ,
    date_connexion DATETIME NOT NULL ,
    FOREIGN KEY (id_membre) REFERENCES Members (id)
);
