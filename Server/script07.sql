#source C:/Users/Kojo/Desktop/facultate/AN 2/SEMESTRUL 2/BAZE DE DATE/PROIECT/Faza1_echipa7 (1)/echipa7/script07.sql;  

/*          Folositi pentru cale simbolul "/", NU "\"         */ 


/*#############################################################*/
/*        PARTEA 1 - sTERGEREA sI RECREAREA BAZEI DE DATE      */

DROP DATABASE AsociatiiStudentestiDB;
CREATE DATABASE AsociatiiStudentestiDB;
USE AsociatiiStudentestiDB;

/*#############################################################*/




/*#############################################################*/
/*                  PARTEA 2 - CREAREA TABELELOR              */

CREATE TABLE tblFacultati(
    idFacultate INT AUTO_INCREMENT PRIMARY KEY,
    numeFacultate VARCHAR(255) NOT NULL,
    oras VARCHAR(100),
    anStudiuLicenta INT DEFAULT 4,
    nrTelefon VARCHAR(20),
    nrSpecializari INT,
    universitateaProvenienta VARCHAR(255) NOT NULL
);

CREATE TABLE tblAsociatiiStudentesti(
    idAsociatie INT AUTO_INCREMENT PRIMARY KEY,
    nume VARCHAR(255) NOT NULL,
    idFacultate INT,
    acronim VARCHAR(50) UNIQUE,
    anInfiintare INT,
    email VARCHAR(100),
    culoareReprezentativa VARCHAR(50),
    FOREIGN KEY (idFacultate) REFERENCES tblFacultati(idFacultate)
);

CREATE TABLE tblDepartamente(
    idDepartament INT AUTO_INCREMENT PRIMARY KEY,
    nume VARCHAR(255) NOT NULL,
    idAsociatie INT,
    categorie ENUM('vocational', 'creare evenimente', 'social-media', 'tehnic') NOT NULL,
    email VARCHAR(100),
    salaSedinta VARCHAR(50),
    ziSedinta ENUM('Luni', 'Marti', 'Miercuri', 'Joi', 'Vineri', 'Sambata', 'Duminica'),
    FOREIGN KEY (idAsociatie) REFERENCES tblAsociatiiStudentesti(idAsociatie)
);

CREATE TABLE tblVoluntari(
    idVoluntar INT AUTO_INCREMENT PRIMARY KEY,
    nume VARCHAR(255) NOT NULL,
    idDepartament INT,
    anInscriere INT NOT NULL,
    nrTelefon VARCHAR(20),
    dataNastere DATE,
    orasNatal VARCHAR(100),
    FOREIGN KEY (idDepartament) REFERENCES tblDepartamente(idDepartament)
);

CREATE TABLE tblConsilieri(
    idConsilier INT AUTO_INCREMENT PRIMARY KEY,
    nume VARCHAR(255) NOT NULL,
    post VARCHAR(100) NOT NULL,
    idDepartament INT,
    dataInceputMandat DATE NOT NULL,
    orasNatal VARCHAR(100),
    nrTelefon VARCHAR(20),
    dataNastere DATE,
    FOREIGN KEY (idDepartament) REFERENCES tblDepartamente(idDepartament)
);

CREATE TABLE tblEveniment(
    idEveniment INT AUTO_INCREMENT PRIMARY KEY,
    nume VARCHAR(255) NOT NULL,
    dataEveniment DATE NOT NULL,
    locatie VARCHAR(255) NOT NULL,
    tipEveniment ENUM('caritabil', 'gaming', 'hackathon', 'social', 'sportiv', 'educational') NOT NULL,
    sponsorPrincipal VARCHAR(255),
    costuriRealizare DECIMAL(10,2) NOT NULL DEFAULT '0.00'
);

CREATE TABLE tblCoruriOrganizare(
    idConsilier INT NOT NULL,
    idEveniment INT NOT NULL,
    PRIMARY KEY (idConsilier, idEveniment),
    FOREIGN KEY (idConsilier) REFERENCES tblConsilieri(idConsilier),
    FOREIGN KEY (idEveniment) REFERENCES tblEveniment(idEveniment)
);

/*#############################################################*/




/*#############################################################*/
/*         PARTEA 3 - INSERAREA INREGISTRARILOR IN TABELE      */
INSERT INTO tblFacultati (idFacultate, numeFacultate, oras, nrSpecializari, anStudiuLicenta, nrTelefon, universitateaProvenienta) VALUES
(1, 'Facultatea de Electronica, Telecomunicatii si Tehnologia Informatiei', 'Bucuresti', 6, 4, '0232201234', 'UNSTPB'),
(2, 'Facultatea de Automatica si Calculatoare', 'Bucuresti', 4, 4, '0264501122', 'UNSTPB'),
(3, 'Facultatea de Medicina', 'Bucuresti', 6, 6, '0214021234', 'UMFCD'),
(4, 'Facultatea de Chimie', 'Bucuresti', 3, 4, '0256332211', 'Universitatea Bucuresti'),
(5, 'Facultatea de Mecanica', 'Craiova', 3, 3, '0232202020', 'Universitatea din Craiova'),
(6, 'Facultatea de Psihologie', 'Brasov', 4, 3, '0268101010', 'UTBV'),
(7, 'Facultatea de Economie', 'Constanta', 5, 3, '0241303030', 'Ovidius'),
(8, 'Facultatea de Litere si Arte', 'Sibiu', 6, 4, '0269606060', 'ULBS'),
(9, 'Facultatea de Inginerie Industriala, Robotica si Managementul Productiei', 'Cluj-Napoca', 2, 4, '0264888888', 'UTC'),
(10, 'Facultatea de Istorie', 'Bucuresti', 3, 3, '0215555555', 'Universitatea Bucuresti');


INSERT INTO tblAsociatiiStudentesti (idAsociatie, nume, acronim, anInfiintare, email, culoareReprezentativa, idFacultate) VALUES
(1, 'Liga studentilor Electronisti', 'LSE', 1991, 'contact@lse.ro', 'albastru', 1),
(2, 'Liga AC', 'LSAC', 1990, 'office@LSAC.ro', 'portocaliu', 2),
(3, 'Societatea Studentilor in Medicina din Bucuresti', 'SSMB', 1875, 'ssmb@umf.ro', 'verde', 3),
(4, 'Asociatia Studentilor Chimisti', 'ASC', 2005, 'asc@chimie.unibuc.ro', 'rosu', 4),
(5, 'Asociatia Studentilor din Facultatea de Mecanica', 'ASFM', 2003, 'asfm@ucv.ro', 'gri', 5),
(6, 'Asociatia Studentilor Psihologi din Romania', 'ASPR', 2007, 'contact@aspr.ro', 'galben', 6),
(7, 'Asociatia Studentilor Economisti din Constanta', 'ASEC', 2010, 'asec@ovidius.ro', 'turcoaz', 7),
(8, 'Liga Studentilor din Sibiu', 'LSS', 2000, 'lss@ulbs.ro', 'mov', 8),
(9, 'Organizatia Studentilor din Mecanica', 'OSM', 2001, 'osm@utcluj.ro', 'negru', 9),
(10, 'Asociatia Studentilor la Istorie', 'ASIUB', 2004, 'asiub@unibuc.ro', 'maro', 10);

INSERT INTO tblDepartamente (idDepartament, nume, categorie, email, salaSedinta, ziSedinta, idAsociatie) VALUES
(1, 'Departament Logistica', 'creare evenimente', 'logistica@lse.ro', 'A101', 'Luni', 1),
(2, 'Departament PR', 'social-media', 'pr@LSAC.ro', 'A205', 'Marti', 2),
(3, 'Departament de Sanatate Publica', 'vocational', 'DSP@ssmb.ro', 'M300', 'Joi', 3),
(4, 'Departament HR', 'creare evenimente', 'hr@asc.ro', 'CH109', 'Vineri', 4),
(5, 'Departament Financiar', 'creare evenimente', 'financiar@asfm.ro', 'ME211', 'Miercuri', 5),
(6, 'Departament Educatie', 'vocational', 'educatie@aspr.ro', 'PS113', 'Marti', 6),
(7, 'Departament Proiecte', 'creare evenimente', 'proiecte@asec.ro', 'EC014', 'Joi', 7),
(8, 'Departament Juridic', 'administrativ', 'juridic@lss.ro', 'LA105', 'Luni', 8),
(9, 'Departament Cultural', 'vocational', 'cultural@osm.ro', 'ME504', 'Vineri', 9),
(10, 'Departament Cercetare', 'tehnic', 'cercetare@asiub.ro', 'IS203', 'Miercuri', 10),
(11, 'Departament Cultural', 'vocational', 'cultural@lse.ro', 'A05', 'Miercuri', 1),
(12, 'Departament Logistica', 'creare evenimente', 'logistica@LSAC.ro', 'A303', 'Marti', 2),
(13, 'Departament de Schimburi Profesionale', 'organizare evenimente', 'YDD@ssmb.ro', 'M02', 'Luni', 3),
(14, 'Departament Experimental', 'tehnic', 'exp@asc.ro', 'CH11', 'Marti', 4),
(15, 'Departament Inovatie', 'tehnic', 'Inovatie@asfm.ro', 'ME53', 'Marti', 5),
(16, 'Departament Design', 'social-media', 'design@aspr.ro', 'PS23', 'Vineri', 6),
(17, 'Departament Bussiness', 'tehnic', 'Bussiness@asec.ro', 'EC048', 'Luni', 7),
(18, 'Departament Pictura', 'vocational', 'pictura@lss.ro', 'LA105', 'Joi', 8),
(19, 'Departament Tehnologie', 'tehnic', 'tehnologie@osm.ro', 'ME306', 'Vineri', 9),
(20, 'Departament Biodiversitate', 'tehnic', 'Biodiversitate@asiub.ro', 'IS203', 'Miercuri', 10);

INSERT INTO tblEveniment (nume, dataEveniment, locatie, tipEveniment, sponsorPrincipal, costuriRealizare) VALUES
('Marathon Caritabil', '2025-05-10', 'Parcul Central, Cluj', 'caritabil', 'Red Cross', 2500.00),
('LAN Party 2025', '2025-06-15', 'Sala Polivalenta, Bucuresti', 'gaming', 'TechZone', 30500.00),
('Hackathon UBB', '2025-04-25', 'ClujHub, Cluj-Napoca', 'hackathon', 'Google', 35000.00),
('Balul Bobocilor FSEGA', '2025-10-20', 'Casa de Cultura a Studentilor, Cluj', 'social', 'Coca Cola', 3000.00),
('Campionat de Fotbal Studentesc', '2025-07-05', 'Stadionul Universitatii, Iasi', 'sportiv', 'Nike', 4000.00),
('Atelier de Public Speaking', '2025-03-22', 'Facultatea de Psihologie, Cluj', 'educational', 'Humanitas', 1800.00),
('Concert Caritabil Rock pentru Viata', '2025-09-12', 'Arenele Romane, Bucuresti', 'caritabil', 'Vodafone', 6000.00),
('ESports Challenge 2025', '2025-11-01', 'Romexpo, Bucuresti', 'gaming', 'ASUS ROG', 17000.00),
('Social Night - Meet & Greet', '2025-05-28', 'Campus Hasdeu, Cluj', 'social', 'Pepsi', NULL),
('Curs de Prim Ajutor', '2025-02-18', 'Facultatea de Medicina, Cluj', 'educational', 'SMURD', NULL);

INSERT INTO tblConsilieri (nume, post, dataNastere, orasNatal, nrTelefon, dataInceputMandat, idDepartament) VALUES

('Mihai Lupu', 'Presedinte', '2003-05-15', 'Mizil', '0712345670', '2024-01-15', 1),
('Cosmin Ichim', 'Vice Presedinte', '2002-09-20', 'Braila', '0723456781', '2024-02-01', 1),
('Ana Mladin', 'Secretar General', '2004-03-12', 'Pitesti', '0734567892', '2024-02-01', 11),

('Daria Cojocaru', 'Coordonator', '2004-01-25', 'Pitesti', '0745678903', '2024-01-10', 1),
('Denis Cristea', 'Vice Coordonator', '2004-04-30', 'Tulcea', '0756789014', '2024-06-12', 1),
('Covaciu Alexandru', 'Secretar', '2004-06-10', 'Pitesti', '0767890125', '2021-01-15', 1),

('Teodor Costescu', 'Coordonator', '2002-09-10', 'Oradea', '0745678914', '2025-03-07', 11),
('Raluca Tanasie', 'Vice Coordonator', '2004-07-04', 'Sibiu', '0756789025', '2023-11-03', 11),
('Alexandra Popescu', 'Secretar', '2003-06-21', 'Craiova', '0767890136', '2025-03-05', 11),

('Delia Stoian', 'Presedinte', '2001-05-15', 'Brasov', '0712345670', '2024-01-15', 12),
('Octavian Popescu', 'Vice Presedinte', '2002-09-20', 'Braila', '0723456781', '2024-02-01', 2),
('Camelia Tanase', 'Secretar General', '2003-03-12', 'Petrosani', '0734567892', '2024-02-01', 12),

('Diana Marinescu', 'Coordonator', '2002-07-22', 'Oradea', '0712345676', '2023-02-01', 2),
('Ioan Popa', 'Vice Coordonator', '2004-08-18', 'Sibiu', '0723456787', '2023-02-03', 2),
('Irina Lupu', 'Secretar', '2003-10-29', 'Craiova', '0734567898', '2023-02-05', 2),

('Georgiana Leustean', 'Coordonator', '2002-12-20', 'Galati', '0712345692', '2021-12-01', 12),
('Stefan Dobre', 'Vice Coordonator', '2003-05-11', 'Bucuresti', '0723456793', '2021-12-03', 12),
('Ionut Avram', 'Secretar', '2004-09-30', 'Brasov', '0734567904', '2021-12-05', 12),

('Aida Stancu', 'Presedinte', '2003-05-15', 'Mioveni', '0712345670', '2022-08-12', 3),
('Cristina Stancu', 'Vice-Presedinte', '2003-05-15', 'Mioveni', '0723456781', '2024-08-12', 13),
('Tudor Butan', 'Secretar General', '2001-03-12', 'Baia Mare', '0734567892', '2024-02-01', 3),

('Marius Voicu', 'Coordonator', '2002-12-12', 'Galati', '0745678909', '2024-03-01', 3),
('Simona Enache', 'Vice Coordonator', '2003-11-03', 'Bucuresti', '0756789010', '2025-01-27', 3),
('Andreea Tudor', 'Secretar', '2004-04-15', 'Brasov', '0767890121', '2023-03-05', 3),

('Elena Sima', 'Coordonator', '2003-02-14', 'Cluj-Napoca', '0745678915', '2022-01-01', 13),
('Stefan Grigore', 'Vice Coordonator', '2002-08-29', 'Timisoara', '0756789026', '2022-01-03', 13),
('Alexandra Curea', 'Secretar', '2004-10-12', 'Iasi', '0767890137', '2022-01-05', 13),

('Mihai Stoica', 'Presedinte', '2002-11-28', 'Bacau', '0712345670', '2022-08-16', 4),
('Stefan Mihailescu', 'Vice Presedinte', '2004-12-28', 'Ramnicu Valcea', '0723456781', '2024-12-27', 14),
('Eusebia Dancila', 'Secretar General', '2003-11-04', 'Slobozia', '0734567892', '2023-12-01', 14),

('Vlad Georgescu', 'Coordonator', '2002-09-05', 'Cluj-Napoca', '0712345672', '2022-12-18', 4),
('Bianca Munteanu', 'Vice Coordonator', '2003-07-08', 'Timisoara', '0723456783', '2023-04-03', 4),
('Adrian Ilie', 'Secretar', '2004-01-22', 'Iasi', '0734567894', '2023-04-03', 4),

('Cristian Barbu', 'Coordonator', '2003-05-05', 'Constanta', '0712345693', '2022-02-01', 14),
('Irina Filip', 'Vice Coordonator', '2002-03-08', 'Sibiu', '0723456794', '2022-02-03', 14),
('Tudor Gheorghiu', 'Secretar', '2004-06-25', 'Galati', '0734567905', '2022-02-05', 14),

('Ionut Gaspar', 'Presedinte', '2001-12-27', 'Caras Severin', '0712345670', '2024-10-10', 15),
('Mariana Castravete', 'Vice Presedinte', '2001-12-09', 'Rosiori', '0723456781', '2025-02-17', 15),
('Elisa Taburet', 'Secretar General', '2002-05-20', 'Ploiesti', '0734567892', '2025-01-09', 5),

('Carmen Petrescu', 'Coordonator', '2002-05-17', 'Constanta', '0745678905', '2024-05-01', 5),
('Stefan Cristea', 'Vice Coordonator', '2003-06-14', 'Sibiu', '0756789016', '2024-05-03', 5),
('Alina Stefan', 'Secretar', '2004-03-19', 'Bucuresti', '0767890127', '2024-05-05', 5),

('Ana-Maria Iancu', 'Coordonator', '2002-11-17', 'Oradea', '0745678916', '2022-03-01', 15),
('Paul Stancu', 'Vice Coordonator', '2003-04-13', 'Bucuresti', '0756789027', '2022-03-03', 15),
('Ioana Nastase', 'Secretar', '2004-08-08', 'Brasov', '0767890138', '2022-03-05', 15),

('Ilie Dumitrescu', 'Presedinte', '2002-07-12', 'Oradea', '0712345670', '2024-02-15', 16),
('Diana Marian', 'Vice Presedinte', '2001-07-09', 'Galati', '0723456781', '2022-12-01', 16),
('Marlena Vasile', 'Secretar General', '2004-03-22', 'Bucuresti', '0734567892', '2024-03-01', 6),

('Florin Dobre', 'Coordonator', '2002-11-11', 'Oradea', '0712345678', '2024-06-01', 6),
('Larisa Banu', 'Vice Coordonator', '2003-10-02', 'Galati', '0723456789', '2022-06-03', 6),
('Dan Marinescu', 'Secretar', '2004-08-23', 'Cluj-Napoca', '0734567890', '2023-06-05', 6),

('Alin Marinescu', 'Coordonator', '2003-07-19', 'Cluj-Napoca', '0712345694', '2022-04-01', 16),
('Roxana Petrescu', 'Vice Coordonator', '2002-05-21', 'Timisoara', '0723456795', '2022-04-03', 16),
('Marius Toma', 'Secretar', '2004-03-18', 'Iasi', '0734567906', '2022-04-05', 16),

('Mihnea Stoian', 'Presedinte', '2003-05-15', 'Bistrita', '0712345670', '2023-02-19', 17),
('Radu Bondei', 'Vice Presedinte', '2002-09-20', 'Suceava', '0723456781', '2024-12-17', 7),
('Cristian Costoiu', 'Secretar General', '2004-03-12', 'Targu Jiu', '0734567892', '2024-02-01', 17),

('Oana Preda', 'Coordonator', '2002-02-20', 'Iasi', '0745678911', '2021-07-01', 7),
('Sebastian Iacob', 'Vice Coordonator', '2003-03-25', 'Craiova', '0756789022', '2021-07-03', 7),
('Cristina Dima', 'Secretar', '2004-07-30', 'Bucuresti', '0767890133', '2021-07-05', 7),

('Cristina Zamfir', 'Coordonator', '2002-01-27', 'Constanta', '0745678917', '2022-05-01', 17),
('Dragos Enache', 'Vice Coordonator', '2004-05-31', 'Sibiu', '0756789028', '2022-05-03', 17),
('Daria Voinea', 'Secretar', '2003-12-14', 'Galati', '0767890139', '2022-05-05', 17),

('Gabriela Ion', 'Presedinte', '2003-05-15', 'Ploiesti', '0712345670', '2022-06-12', 8),
('Irina Sapunaru', 'Vice Presedinte', '2002-09-20', 'Craiova', '0723456781', '2023-10-10', 8),
('Raluca Minerva', 'Secretar General', '2004-03-12', 'Calarasi', '0734567892', '2023-09-11', 18),

('Ionut Florescu', 'Coordonator', '2002-06-16', 'Timisoara', '0712345680', '2021-08-01', 8),
('Patricia Neagu', 'Vice Coordonator', '2003-12-19', 'Sibiu', '0723456791', '2021-08-03', 8),
('Miruna Voinea', 'Secretar', '2004-09-21', 'Galati', '0734567902', '2021-08-05', 8),

('Vlad Petcu', 'Coordonator', '2003-10-01', 'Oradea', '0712345695', '2022-06-01', 18),
('Oana Nedelcu', 'Vice Coordonator', '2002-09-17', 'Bucuresti', '0723456796', '2022-06-03', 18),
('George Pavel', 'Secretar', '2004-02-09', 'Brasov', '0734567907', '2022-06-05', 18),

('Ionut Bercea', 'Presedinte', '2002-11-05', 'Iasi', '0712345670', '2023-01-15', 9),
('Matei Amariei', 'Vice Presedinte', '2002-09-20', 'Arad', '0723456781', '2024-12-02', 9),
('Adela Nadin', 'Secretar General', '2003-11-12', 'Targu Mures', '0734567892', '2024-06-03', 19),

('Alexandru stan', 'Coordonator', '2002-04-01', 'Oradea', '0745678913', '2021-09-01', 9),
('Ioana Apostol', 'Vice Coordonator', '2003-05-07', 'Cluj-Napoca', '0756789024', '2021-09-03', 9),
('Paul Dragan', 'Secretar', '2004-12-17', 'Iasi', '0767890135', '2021-09-05', 9),

('Laura Iliescu', 'Coordonator', '2002-06-24', 'Cluj-Napoca', '0745678918', '2022-07-01', 19),
('Sebastian Badea', 'Vice Coordonator', '2003-01-05', 'Timisoara', '0756789029', '2022-07-03', 19),
('Cezara Anghel', 'Secretar', '2004-07-15', 'Iasi', '0767890140', '2022-07-05', 19),

('Ciprian Bogdan', 'Presedinte', '2003-06-12', 'Piatra Neamt', '0712345670', '2023-09-07', 20),
('Anastasia Paraschiv', 'Vice Presedinte', '2002-10-21', 'Buzau', '0723456781', '2024-12-19', 10),
('Andrei Paraschiv', 'Secretar General', '2004-02-24', 'Buzau', '0734567892', '2024-10-24', 20),

('Larisa Muntean', 'Coordonator', '2003-03-15', 'Brasov', '0712345691', '2021-10-01', 10),
('Dorin Pavel', 'Vice Coordonator', '2004-01-28', 'Iasi', '0723456792', '2021-10-03', 10),
('Ana Petcu', 'Secretar', '2002-11-02', 'Constanta', '0734567903', '2021-10-05', 10),

('Catalina Rusu', 'Coordonator', '2003-09-12', 'Brasov', '0771234561', '2022-01-15', 20),
('Andrei Stoica', 'Vice Coordonator', '2004-03-08', 'Timisoara', '0772345672', '2022-01-17', 20),
('Sabina Costache', 'Secretar', '2002-11-24', 'Iasi', '0773456783', '2022-01-20', 20);


INSERT INTO tblVoluntari (nume, idDepartament, anInscriere, nrTelefon, dataNastere, orasNatal) VALUES
('Andrei Popescu', 1, 2023, '0721123456', '2001-05-12', 'Bucuresti'),
('Maria Ionescu', 2, 2022, '0723344556', '2000-11-23', 'Cluj-Napoca'),
('Ion Vasilescu', 1, 2024, '0733445566', '2002-02-28', 'Iasi'),
('Elena Georgescu', 3, 2021, '0744556677', '2001-07-15', 'Constanta'),
('Radu Dumitrescu', 2, 2023, '0755667788', '2002-03-03', 'Timisoara'),
('Ana Stan', 4, 2024, '0766778899', '2005-12-09', 'Brasov'),
('Mihai Marinescu', 1, 2022, '0777889900', '2005-06-18', 'Sibiu'),
('Cristina Petrescu', 3, 2021, '0788990011', '2004-10-30', 'Oradea'),
('Bogdan Rusu', 2, 2024, '0799001122', '2001-01-25', 'Ploiesti'),
('Ioana Dobre', 4, 2022, '0700112233', '2002-04-14', 'Galati'),
('George Barbu', 1, 2023, '0721223344', '2000-08-21', 'Bacau'),
('Larisa Neagu', 2, 2021, '0732334455', '2002-09-12', 'Arad'),
('Paul Grigore', 3, 2024, '0743445566', '2003-03-19', 'Satu Mare'),
('Alexandra Lungu', 4, 2022, '0754556677', '2003-05-05', 'Craiova'),
('Sorin Enache', 1, 2021, '0765667788', '2001-07-08', 'Baia Mare'),
('Bianca Moldovan', 2, 2023, '0776778899', '2004-11-17', 'Targu Mures'),
('Vlad Cristea', 3, 2022, '0787889900', '2004-01-11', 'Pitesti'),
('Raluca Pavel', 4, 2024, '0798990011', '2002-06-20', 'Slatina'),
('Florin Ilie', 1, 2023, '0709001122', '2003-12-29', 'Vaslui'),
('Diana Tudor', 2, 2021, '0710112233', '2003-08-03', 'Deva'),
('Adrian Mihaila', 3, 2022, '0721010101', '2004-07-10', 'Focsani'),
('Teodora Florescu', 2, 2023, '0732020202', '2001-09-27', 'Resita'),
('Rares Zamfir', 4, 2024, '0743030303', '2000-02-19', 'Alba Iulia'),
('Simona Paun', 1, 2021, '0754040404', '2002-11-05', 'Tulcea'),
('Ionut Cazacu', 2, 2022, '0765050505', '2004-04-16', 'Roman'),
('Gabriela Muresan', 3, 2024, '0776060606', '2003-06-25', 'Botosani'),
('Sebastian Dima', 1, 2023, '0787070707', '2001-03-01', 'Bistrita'),
('Anca Balan', 4, 2022, '0798080808', '2004-08-08', 'Slobozia'),
('Claudiu Popa', 2, 2021, '0709090909', '2005-10-13', 'Calarasi'),
('Ramona Serban', 3, 2024, '0710101010', '2001-05-22', 'Giurgiu'),
('Ovidiu Marinescu', 1, 2022, '0721111111', '2004-07-30', 'Zalau'),
('Daniela Sava', 2, 2023, '0732121212', '2004-01-07', 'Vulcan'),
('Tudor Anton', 3, 2021, '0743131313', '2003-12-01', 'Pascani'),
('Claudia Radoi', 4, 2024, '0754141414', '2001-11-15', 'Ramnicu Valcea'),
('Victor Cojocaru', 1, 2023, '0765151515', '2004-03-28', 'Curtea de Arges'),
('Cristina Moise', 2, 2021, '0776161616', '2003-09-17', 'Medgidia'),
('Alin Toma', 3, 2022, '0787171717', '2004-04-09', 'Caracal'),
('Paula Draghici', 4, 2024, '0798181818', '2002-06-12', 'Fagaras'),
('Marius Chiriac', 1, 2022, '0709191919', '2003-02-26', 'Onesti'),
('Georgiana Nedelcu', 2, 2023, '0710202020', '2001-05-20', 'Sighetu Marmatiei'),
('Maria Popescu', 5, 2021, '0721123456', '2001-03-15', 'Bucuresti'),
('Ion Ionescu', 5, 2022, '0732123456', '2002-07-22', 'Cluj-Napoca'),
('Elena Vasilescu', 5, 2023, '0743123456', '2003-11-05', 'Timisoara'),
('Andrei Munteanu', 6, 2021, '0754123456', '2001-02-18', 'Iasi'),
('Ana Stan', 6, 2022, '0765123456', '2002-09-30', 'Constanta'),
('Mihai Radu', 6, 2023, '0776123456', '2003-04-12', 'Brasov'),
('Cristina Neagu', 7, 2021, '0787123456', '2001-08-25', 'Sibiu'),
('Alexandru Pop', 7, 2022, '0798123456', '2002-01-07', 'Oradea'),
('Raluca Marin', 7, 2023, '0719123456', '2003-12-14', 'Arad'),
('George Dumitrescu', 8, 2021, '0720123456', '2001-06-28', 'Pitesti'),
('Diana Olteanu', 8, 2022, '0731123456', '2002-10-03', 'Bacau'),
('Bogdan Enache', 8, 2023, '0742123456', '2003-05-19', 'Suceava'),
('Simona Tudor', 9, 2021, '0753123456', '2001-02-11', 'Ploiesti'),
('Adrian Cojocaru', 9, 2022, '0764123456', '2002-07-24', 'Targu Mures'),
('Larisa Gheorghe', 9, 2023, '0775123456', '2003-04-05', 'Buzau'),
('Vladimir Petrescu', 10, 2021, '0786123456', '2001-09-17', 'Drobeta-Turnu Severin'),
('Ioana Badea', 10, 2022, '0797123456', '2002-11-23', 'Focsani'),
('Radu Stoica', 10, 2023, '0718123456', '2003-03-08', 'Ramnicu Valcea'),
('Gabriela Lupu', 11, 2021, '0729123456', '2001-08-14', 'Botosani'),
('Ciprian Nistor', 11, 2022, '0730123456', '2002-12-27', 'Satu Mare'),
('Andreea Miron', 11, 2023, '0741123456', '2003-01-30', 'Alba Iulia'),
('Florin Dobre', 12, 2021, '0752123456', '2001-05-22', 'Giurgiu'),
('Monica Serban', 12, 2022, '0763123456', '2002-10-15', 'Slatina'),
('Sorin Toma', 12, 2023, '0774123456', '2003-07-08', 'Calarasi'),
('Nicoleta Barbu', 13, 2021, '0785123456', '2001-02-19', 'Vaslui'),
('Marian Florea', 13, 2022, '0796123456', '2002-04-03', 'Tulcea'),
('Corina Sandu', 13, 2023, '0717123456', '2003-06-26', 'Resita'),
('Victor Angelescu', 14, 2021, '0728123456', '2001-09-10', 'Barlad'),
('Georgeta Iacob', 14, 2022, '0739123456', '2002-03-13', 'Deva'),
('Cosmin Oprea', 14, 2023, '0740123456', '2003-08-07', 'Zalau'),
('Livia Parvu', 15, 2021, '0751123456', '2001-01-24', 'Sfantu Gheorghe'),
('Raul Moldovan', 15, 2022, '0762123456', '2002-07-18', 'Campina'),
('Dora Constantinescu', 15, 2023, '0773123456', '2003-12-01', 'Radauti'),
('Horia Manole', 16, 2021, '0784123456', '2001-02-28', 'Curtea de Arges'),
('Claudia serban', 16, 2022, '0795123456', '2002-10-11', 'Miercurea Ciuc'),
('Teodor Rusu', 16, 2023, '0716123456', '2003-04-05', 'Husi'),
('Irina Tanase', 17, 2021, '0727123456', '2001-11-20', 'Caracal'),
('Sebastian Craciun', 17, 2022, '0738123456', '2002-06-09', 'Fagaras'),
('Ema Dobrescu', 17, 2023, '0749123456', '2003-09-14', 'Bailesti'),
('Octavian Gaman', 18, 2021, '0750123456', '2001-03-27', 'Lugoj'),
('Laura Diaconu', 18, 2022, '0761123456', '2002-08-12', 'Caransebes'),
('Vasile Nita', 18, 2023, '0772123456', '2003-05-03', 'Codlea'),
('Anca Popovici', 19, 2021, '0783123456', '2001-12-16', 'Mangalia'),
('Robert Enescu', 19, 2022, '0794123456', '2002-02-09', 'Odorheiu Secuiesc'),
('Silvia Bratu', 19, 2023, '0715123456', '2003-07-22', 'Turnu Magurele'),
('Dan Costache', 20, 2021, '0726123456', '2001-10-25', 'Carei'),
('Camelia Nastase', 20, 2022, '0737123456', '2002-01-18', 'Sighetu Marmatiei'),
('Bogdan Iliescu', 20, 2023, '0748123456', '2003-04-07', 'Dej');

INSERT INTO tblCoruriOrganizare (idConsilier, idEveniment) VALUES
(1, 1),  -- Consilierul 1 organizeaza Evenimentul 1
(1, 2),  -- Consilierul 1 organizeaza si Evenimentul 2 (acelasi consilier, mai multe evenimente)
(2, 1),  -- Consilierul 2 organizeaza si el Evenimentul 1 (eveniment cu mai multi consilieri)
(3, 3),
(4, 4),
(5, 5),
(6, 6),
(7, 7),
(8, 8),
(9, 9),
(10, 10), 
(11, 2),  
(12, 1),  
(13, 3),
(14, 4),
(15, 5),
(16, 6),
(17, 7),
(18, 8),
(19, 9),
(20, 10);


/*#############################################################*/



/*#############################################################*/
/*  PARTEA 4 - VIZUALIZAREA STUCTURII BD SI A INREGISTRARILOR  */
DESCRIBE tblFacultati;
DESCRIBE tblAsociatiiStudentesti;
DESCRIBE tblDepartamente;
DESCRIBE tblVoluntari;
DESCRIBE tblConsilieri;
DESCRIBE tblCoruriOrganizare;
DESCRIBE tblEveniment;

SELECT * FROM tblFacultati;
SELECT * FROM tblAsociatiiStudentesti;
SELECT * FROM tblDepartamente;
SELECT * FROM tblVoluntari;
SELECT * FROM tblConsilieri;
SELECT * FROM tblCoruriOrganizare;
SELECT * FROM tblEveniment;

/*#############################################################*/




/* 
- Nu stergeti comentariile de mai sus

- REDENUMITI FISIERUL  scriptXX.sql astfel incat XX sa coincida cu numarul echipei de BD. Ex: script07.sql

- sCRIPTUL AR TREBUI sA POATA FI RULAT FARA NICI O EROARE!

- ATENTIE LA CHEILE sTRAINE! Nu uitati sa modificati motorul de stocare pentru tabele, la InnoDB, pentru a functiona constrangerile de cheie straina (vezi laborator 1, pagina 16 - Observatie)

*/