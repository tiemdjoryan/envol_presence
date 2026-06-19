CREATE TABLE IF NOT EXISTS Stagiaire (
    id_stagiaire INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR NOT NULL,
    prénom VARCHAR NOT NULL, 
    email VARCHAR NOT NULL,
    date_naissance date NOT NULL,
    mot_de_passe PASSWORD NOT NULL,
    etablissement VARCHAR,
    CONSTRAINT FOREIGN KEY id_formation REFERENCES Formation
),

CREATE TABLE IF NOT EXISTS Formateur (
    id_formateur INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR NOT NULL,
    prénom VARCHAR NOT NULL,
    sexe CHAR NOT NULL,
    spécialité VARCHAR NOT NULL,
    email VARCHAR NOT NULL,

),

CREATE TABLE IF NOT EXISTS Formation (
    id_formation INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR NOT NULL,
    description_f VARCHAR NOT NULL,
    date_debut DATE,
    date_fin DATE,
    CONSTRAINT FOREIGN KEY id_formateur REFERENCES Formateur
),

CREATE TABLE IF NOT EXISTS Administrateur (
    id_admin INT PRIMARY KEY AUTO_INCREMENT,
    nom_admin VARCHAR NOT NULL,
    prénom_admin VARCHAR NOT NULL,
    sexe_admin CHAR NOT NULL,
    email_admin VARCHAR   NOT NULL
),

CREATE TABLE IF NOT EXISTS   Secrétaire (
    id_secretaire INT PRIMARY KEY AUTO_INCREMENT,
    nom_secretaire VARCHAR NOT NULL,
    prénom_secretaire VARCHAR NOT NULL,
    email_secretaire VARCHAR NOT NULL,
    CONSTRAINT FOREIGN KEY id_permission REFERENCES Permission
),

CREATE TABLE IF NOT EXISTS Arrivée (
    id_arrivée INT PRIMARY KEY AUTO_INCREMENT,
    heure time NOT NULL,
    date_jour DATE NOT NULL,
    CONSTRAINT FOREIGN KEY id_stagiaire REFERENCES Stagiaire
),

CREATE TABLE IF NOT EXISTS Séance (
    id_séance INT PRIMARY KEY AUTO_INCREMENT,
    contenu VARCHAR NOT NULL,
    date_debut DATE,
    duree TIME
),

CREATE TABLE IF NOT EXISTS Permission (
    id_permission INT PRIMARY KEY AUTO_INCREMENT,
    motif VARCHAR NOT NULL,
    date_permission DATE,
    durée_permission TIME
),

CREATE TABLE IF NOT EXISTS Rapport (
    id_rapport INT PRIMARY KEY AUTO_INCREMENT,
    objet VARCHAR NOT NULL,
    date_génération DATE NOT NULL,
    CONSTRAINT FOREIGN KEY id_secretaire REFERENCES Secrétaire
), 

CREATE TABLE IF NOT EXISTS Punition (
    id_punition INT PRIMARY KEY AUTO_INCREMENT,
    motif_punition VARCHAR NOT NULL,
),

CREATE TABLE IF NOT EXISTS Participation (
    id_participation INT PRIMARY KEY AUTO_INCREMENT,
    duree DATE,
    CONSTRAINT FOREIGN KEY id_stagiaire REFERENCES Stagiaire,
    CONSTRAINT FOREIGN KEY id_séance REFERENCES Séance
),

CREATE TABLE IF NOT EXISTS Demande (
    id_demande INT PRIMARY KEY AUTO_INCREMENT,
    jour_demande DATE,
    CONSTRAINT FOREIGN KEY id_stagiaire REFERENCES Stagiaire,
    CONSTRAINT FOREIGN KEY id_permission REFERENCES Permission
),

CREATE TABLE IF NOT EXISTS Infliction (
    id_infliger INT PRIMARY KEY AUTO_INCREMENT,
    nom_punition VARCHAR NOT NULL,
    CONSTRAINT FOREIGN KEY id_stagiaire REFERENCES Stagiaire,
    CONSTRAINT FOREIGN KEY id_punition REFERENCES Punition
)