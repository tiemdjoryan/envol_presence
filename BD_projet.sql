CREATE TABLE IF NOT EXISTS Stagiaire (
    id_stagiaire INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(20) NOT NULL,
    prenom VARCHAR(20) NOT NULL, 
    email VARCHAR(20) NOT NULL,
    date_naissance date NOT NULL,
    mot_de_passe VARCHAR(10) NOT NULL,
    etablissement VARCHAR(20),
    id_formation INT,
    CONSTRAINT fk_stagiaire_formation FOREIGN KEY (id_formation) REFERENCES Formation (id_formation)
   
);

CREATE TABLE IF NOT EXISTS Formateur (
    id_formateur INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(20) NOT NULL,
    prenom VARCHAR(20) NOT NULL,
    sexe CHAR NOT NULL,
    specialite VARCHAR(20) NOT NULL,
    email VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS Formation (
    id_formation INT PRIMARY KEY AUTO_INCREMENT,
    libelle VARCHAR(20) NOT NULL,
    description_f VARCHAR(20) NOT NULL,
    date_debut DATE,
    date_fin DATE,
    id_formateur INT,
    CONSTRAINT fk_formateur FOREIGN KEY (id_formateur) REFERENCES Formateur (id_formateur)
);

CREATE TABLE IF NOT EXISTS Administrateur (
    id_admin INT PRIMARY KEY AUTO_INCREMENT,
    nom_admin VARCHAR(20) NOT NULL,
    prenom_admin VARCHAR(20) NOT NULL,
    sexe_admin CHAR(1) NOT NULL,
    email_admin VARCHAR(20)   NOT NULL
);

CREATE TABLE IF NOT EXISTS Secretaire (
    id_secretaire INT PRIMARY KEY AUTO_INCREMENT,
    nom_secretaire VARCHAR(20) NOT NULL,
    prenom_secretaire VARCHAR(20) NOT NULL,
    email_secretaire VARCHAR(20) NOT NULL,
    id_permission INT,
    CONSTRAINT fk_permission FOREIGN KEY (id_permission) REFERENCES Permission (id_permission)
);

CREATE TABLE IF NOT EXISTS Arrivee (
    id_arrivee INT PRIMARY KEY AUTO_INCREMENT,
    heure time NOT NULL,
    date_jour DATE NOT NULL,
    id_stagiaire INT,
    CONSTRAINT fk_stagiaire FOREIGN KEY (id_stagiaire) REFERENCES Stagiaire (id_stagiaire)
);

CREATE TABLE IF NOT EXISTS Seance (
    id_seance INT PRIMARY KEY AUTO_INCREMENT,
    contenu VARCHAR(20) NOT NULL,
    date_debut DATE,
    duree TIME
);

CREATE TABLE IF NOT EXISTS Permission (
    id_permission INT PRIMARY KEY AUTO_INCREMENT,
    motif VARCHAR(50) NOT NULL,
    date_permission DATE,
    duree_permission TIME
);

CREATE TABLE IF NOT EXISTS Rapport (
    id_rapport INT PRIMARY KEY AUTO_INCREMENT,
    objet VARCHAR(20) NOT NULL,
    date_generation DATE NOT NULL,
    id_secretaire INT,
    CONSTRAINT fk_secretaire FOREIGN KEY (id_secretaire) REFERENCES Secretaire (id_secretaire)
); 

CREATE TABLE IF NOT EXISTS Punition (
    id_punition INT PRIMARY KEY AUTO_INCREMENT,
    motif_punition VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS Participation (
    id_participation INT PRIMARY KEY AUTO_INCREMENT,
    duree DATE,
    id_seance INT,
    id_stagiaire INT,
    CONSTRAINT fk_stagiaire FOREIGN KEY (id_stagiaire) REFERENCES Stagiaire (id_stagiaire), 
    CONSTRAINT fk_seance FOREIGN KEY (id_seance) REFERENCES Seance (id_seance)
);

CREATE TABLE IF NOT EXISTS Demande (
    id_demande INT PRIMARY KEY AUTO_INCREMENT,
    jour_demande DATE,
    id_stagiaire INT,
    id_permission INT,
    CONSTRAINT fk_stagiaire FOREIGN KEY (id_stagiaire) REFERENCES Stagiaire (id_stagiaire),
    CONSTRAINT fk_permission FOREIGN KEY (id_permission) REFERENCES Permission (id_permission)
);

CREATE TABLE IF NOT EXISTS Infliction (
    id_infliger INT PRIMARY KEY AUTO_INCREMENT,
    nom_punition VARCHAR(20) NOT NULL,
    id_stagiaire INT,
    id_punition INT,
    CONSTRAINT fk_stagiaire FOREIGN KEY (id_stagiaire) REFERENCES Stagiaire (id_stagiaire),
    CONSTRAINT fk_punition FOREIGN KEY (id_punition) REFERENCES Punition (id_punition)
);