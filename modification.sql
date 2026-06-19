ALTER TABLE Stagiaire MODIFY mot_de_passe VARCHAR(255) NOT NULL ;
ALTER TABLE Stagiaire ADD ip_address VARCHAR(20);
ALTER TABLE Administrateur ADD mot_de_passe VARCHAR(255) NOT NULL ;
ALTER TABLE Formateur ADD mot_de_passe VARCHAR(255) NOT NULL ;
ALTER TABLE Secretaire ADD mot_de_passe VARCHAR(255) NOT NULL ;

ALTER TABLE Formateur RENAME COLUMN nom TO nom_formateur;
ALTER TABLE Formateur RENAME COLUMN prenom TO prenom_formateur;

<-- insertion administrateur -->
INSERT INTO administrateur VALUES (1,'FANKEM','MICHAEL','masculin','fankemmicheal@gmail.com','$2y$10$RqFzFLqvxrcMFAIcS5Cmbuts0GIAhRM32yJQoS4p7JZ21VvvI1DvG');

alter table stagiaire modify email varchar(200) NOT NULL UNIQUE;alter table formateur modify email_formateur varchar(200) NOT NULL UNIQUE;

alter table administrateur modify email_admin varchar(200) not null UNIQUE;
alter table secretaire modify email_secretaire varchar(200) not null UNIQUE;