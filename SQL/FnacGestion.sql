DROP DATABASE IF EXISTS FnacGestion;
CREATE DATABASE FnacGestion;
USE FnacGestion;

CREATE TABLE Client (
	id INT(5) NOT NULL AUTO_INCREMENT,
	nom VARCHAR(50),
	prenom VARCHAR(50),
	email VARCHAR(50) UNIQUE,
	password VARCHAR(255),
	adresse VARCHAR(100),
	tel VARCHAR(20),
	dateInscription DATE,
	PRIMARY KEY(id)
);

CREATE TABLE Employe (
	id INT(5) NOT NULL AUTO_INCREMENT,
	nom VARCHAR(50),
	prenom VARCHAR(50),
	email VARCHAR(50) UNIQUE,
	password VARCHAR(255),
	poste VARCHAR(50),
	dateEmbauche DATE,
	PRIMARY KEY(id)
);

CREATE TABLE Livre (
	id INT(5) NOT NULL AUTO_INCREMENT,
	titre VARCHAR(100),
	auteur VARCHAR(100),
	isbn VARCHAR(20),
	genre VARCHAR(50),
	prix FLOAT,
	prixLocation FLOAT,
	stock INT,
	disponibleLocation BOOLEAN DEFAULT TRUE,
	PRIMARY KEY(id)
);

CREATE TABLE Achat (
	id INT(5) NOT NULL AUTO_INCREMENT,
	dateAchat DATE,
	quantite INT,
	prixTotal FLOAT,
	idClient INT(5) NOT NULL,
	idLivre INT(5) NOT NULL,
	idEmploye INT(5),
	FOREIGN KEY(idClient) REFERENCES Client(id),
	FOREIGN KEY(idLivre) REFERENCES Livre(id),
	FOREIGN KEY(idEmploye) REFERENCES Employe(id),
	PRIMARY KEY(id)
);

CREATE TABLE Location (
	id INT(5) NOT NULL AUTO_INCREMENT,
	dateLocation DATE,
	dateRetourPrevue DATE,
	dateRetourEffective DATE,
	prixLocation FLOAT,
	statut VARCHAR(20) DEFAULT 'En cours',
	idClient INT(5) NOT NULL,
	idLivre INT(5) NOT NULL,
	idEmploye INT(5),
	FOREIGN KEY(idClient) REFERENCES Client(id),
	FOREIGN KEY(idLivre) REFERENCES Livre(id),
	FOREIGN KEY(idEmploye) REFERENCES Employe(id),
	PRIMARY KEY(id)
);

INSERT INTO Employe (nom, prenom, email, password, poste, dateEmbauche) VALUES
('Dupont', 'Marie', 'marie@fnac.fr', 'password', 'Responsable', '2020-01-15'),
('Martin', 'Pierre', 'pierre@fnac.fr', 'password', 'Vendeur', '2021-06-20');

INSERT INTO Client (nom, prenom, email, password, adresse, tel, dateInscription) VALUES
('Bernard', 'Jean', 'jean@email.com', 'password', '12 rue de Paris', '0612345678', '2023-01-10'),
('Petit', 'Sophie', 'sophie@email.com', 'password', '5 avenue Victor Hugo', '0698765432', '2023-03-15');

INSERT INTO Livre (titre, auteur, isbn, genre, prix, prixLocation, stock, disponibleLocation) VALUES
('Le Petit Prince', 'Antoine de Saint-Exupery', '978-2070612758', 'Conte', 7.90, 2.00, 25, TRUE),
('1984', 'George Orwell', '978-2070368228', 'Science-Fiction', 8.50, 2.50, 15, TRUE),
('Les Miserables', 'Victor Hugo', '978-2253004226', 'Roman', 12.90, 3.00, 10, TRUE);