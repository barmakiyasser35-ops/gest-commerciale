DROP DATABASE IF EXISTS gestcom;
CREATE DATABASE gestcom;
USE gestcom;

CREATE TABLE produit(
    codeprod INT PRIMARY KEY,
    designation VARCHAR(100) NOT NULL,
    prix DECIMAL(10,2) NOT NULL CHECK(prix > 0),
    stock INT NOT NULL CHECK(stock >= 0),
    image VARCHAR(255)
);

CREATE TABLE client(
    codeclient INT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    telephone VARCHAR(20),
    adresse VARCHAR(100)
);

CREATE TABLE gestionnaire(
    matricule INT PRIMARY KEY,
    mdp VARCHAR(255) NOT NULL,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL
);

CREATE TABLE vente(
    codevente INT AUTO_INCREMENT PRIMARY KEY,
    codeclient INT,
    datevente DATE,
    montanttotal DECIMAL(10,2) DEFAULT 0,

    FOREIGN KEY(codeclient)
    REFERENCES client(codeclient)
);

CREATE TABLE lignevente(
    codeligne INT AUTO_INCREMENT PRIMARY KEY,
    codevente INT,
    codeprod INT,
    quantite INT NOT NULL CHECK(quantite > 0),
    prixvente DECIMAL(10,2),

    FOREIGN KEY(codevente)
    REFERENCES vente(codevente),

    FOREIGN KEY(codeprod)
    REFERENCES produit(codeprod)
);



INSERT INTO produit VALUES
(1,'Clavier',150,20,'clavier.jpg'),
(2,'Souris',80,30,'souris.jpg'),
(3,'Ecran 22',1200,10,'ecran22.jpg'),
(4,'Ecran 24',1800,8,'ecran24.jpg'),
(5,'PC Portable HP',6500,5,'hp.jpg'),
(6,'PC Portable Dell',7200,4,'dell.jpg'),
(7,'Imprimante Canon',1300,6,'canon.jpg'),
(8,'Disque SSD 500Go',500,15,'ssd.jpg'),
(9,'Cle USB 64Go',90,25,'usb.jpg'),
(10,'Casque Audio',250,18,'casque.jpg');

INSERT INTO client VALUES
(1,'Alaoui','Ahmed','0611111111','Casablanca'),
(2,'Bennani','Youssef','0622222222','Rabat'),
(3,'Karimi','Sara','0633333333','Fes'),
(4,'Amrani','Hicham','0644444444','Marrakech'),
(5,'Tazi','Nadia','0655555555','Agadir');

INSERT INTO gestionnaire VALUES
(1001,'admin123','Ali','Karim'),
(1002,'admin456','Samir','Nabil');
