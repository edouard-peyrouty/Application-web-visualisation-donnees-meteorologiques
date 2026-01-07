CREATE TABLE Compte (
    login VARCHAR(20) PRIMARY KEY,
    password VARCHAR(256),
    couleur VARCHAR(7),
    est_admin BOOLEAN,
    en_attente BOOLEAN
);

CREATE TABLE Item (
    IdItem INT AUTO_INCREMENT PRIMARY KEY,
    type_item VARCHAR(20),
    titre VARCHAR(20),
    -- visibilite BOOLEAN,
    parametre VARCHAR(20),
    -- statistique VARCHAR(20),
    date_debut DATE,
    date_fin DATE,
    precision_temporelle VARCHAR(20),
    zone_spatiale VARCHAR(20),
    precision_spatiale VARCHAR(20),
    -- deuxieme_parametre VARCHAR(20),
    -- type_normale VARCHAR(20),
    login_compte VARCHAR(20),
    -- IdNormale INT,
    valeur_min INT,
    valeur_max INT,
    FOREIGN KEY (login_compte) REFERENCES Compte(login) ON DELETE CASCADE
    -- FOREIGN KEY (IdNormale) REFERENCES Normale(IdNormale)
);

CREATE TABLE Normale (
    IdNormale INT AUTO_INCREMENT PRIMARY KEY,
    parametre VARCHAR(20),
    statistique VARCHAR(20),
    date_debut DATE,
    type_normale VARCHAR(20),
    valeurs INT
);

CREATE TABLE Dashboard (
    IdDashboard INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(20),
    -- visibilite BOOLEAN,
    couleur_fond VARCHAR(7),
    item1 INT,
    item2 INT,
    item3 INT,
    item4 INT,
    login_compte VARCHAR(20),
    FOREIGN KEY (item1) REFERENCES Item(IdItem) ON DELETE CASCADE,
    FOREIGN KEY (item2) REFERENCES Item(IdItem) ON DELETE CASCADE,
    FOREIGN KEY (item3) REFERENCES Item(IdItem) ON DELETE CASCADE,
    FOREIGN KEY (item4) REFERENCES Item(IdItem) ON DELETE CASCADE,
    isPublic BOOLEAN,
    FOREIGN KEY (login_compte) REFERENCES Compte(login)
);

CREATE TABLE FavoriteDashBoard (
    IdFavoriteDashboard INT AUTO_INCREMENT PRIMARY KEY,
    dashboard INT,
    login_compte VARCHAR(20),

    FOREIGN KEY (dashboard) REFERENCES Dashboard(IdDashboard) ON DELETE CASCADE,
    FOREIGN KEY (login_compte) REFERENCES Compte(login) ON DELETE CASCADE
);


CREATE TABLE Station (
  `numer_sta` int NOT NULL PRIMARY KEY,
  `nom` varchar(20) DEFAULT NULL,
  `code_reg` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `code_dep` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `longitude` varchar(20) DEFAULT NULL,
  `latitude` varchar(20) DEFAULT NULL
);

CREATE TABLE MapStation (
    IdMapStation INT AUTO_INCREMENT PRIMARY KEY,
    IdStation INT,
    IdDashboard INT,
    titre VARCHAR(20),
    visibilite BOOLEAN,
    echelle VARCHAR(20),
    FOREIGN KEY (IdStation) REFERENCES Station(numer_sta),
    FOREIGN KEY (IdDashboard) REFERENCES Dashboard(IdDashboard)
);

CREATE TABLE MotCle (
    mot VARCHAR(20) PRIMARY KEY
);

CREATE TABLE AssociationMotCle (
    mot VARCHAR(20),
    IdConteneur INT,
    type_conteneur VARCHAR(20),
    PRIMARY KEY (mot, IdConteneur),
    FOREIGN KEY (mot) REFERENCES MotCle(mot)
);

CREATE TABLE UtilisateurStation (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    IdStation INT NOT NULL,
    login_utilisateur VARCHAR(20) NOT NULL,
    FOREIGN KEY (IdStation) REFERENCES Station(numer_sta),
    FOREIGN KEY (login_utilisateur) REFERENCES Compte(login) ON DELETE CASCADE
);

CREATE TABLE `Message` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `expediteur` VARCHAR(20) NOT NULL,
    `destinataire` VARCHAR(20) NOT NULL,
    `contenu` TEXT NOT NULL,
    `date_envoi` DATETIME NOT NULL
);

--  Insert

INSERT INTO `Compte` (`login`, `password`, `couleur`, `est_admin`, `en_attente`) VALUES
('admin', '$2y$10$qCxcETb3ngJF7dkAcVbi0.2wakhIgGBAEE.lZQe0k/KNGI/nlarMa', '#FDD7ED', 1, 0);

INSERT INTO `Station` (`numer_sta`, `nom`, `code_reg`, `code_dep`, `longitude`, `latitude`) VALUES
(7005, 'ABBEVILLE', '32', '80', '1.834', '50.136'),
(7015, 'LILLE-LESQUIN', '32', '59', '3.0975', '50.57'),
(7020, 'PTE DE LA HAGUE', '28', '50', '-1.939833', '49.725167'),
(7027, 'CAEN-CARPIQUET', '28', '14', '-0.456167', '49.18'),
(7037, 'ROUEN-BOOS', '28', '76', '1.181667', '49.383'),
(7072, 'REIMS-PRUNAY', '44', '51', '4.155333', '49.209667'),
(7110, 'BREST-GUIPAVAS', '53', '29', '-4.412', '48.444167'),
(7117, 'PLOUMANAC\'H', '53', '22', '-3.473167', '48.825833'),
(7130, 'RENNES-ST JACQUES', '53', '35', '-1.734', '48.068833'),
(7139, 'ALENCON', '28', '61', '0.110167', '48.4455'),
(7149, 'ORLY', '11', '91', '2.384333', '48.716833'),
(7168, 'TROYES-BARBEREY', '44', '10', '4.02', '48.324667'),
(7181, 'NANCY-OCHEY', '44', '54', '5.959833', '48.581'),
(7190, 'STRASBOURG-ENTZHEIM', '44', '67', '7.640333', '48.5495'),
(7207, 'BELLE ILE-LE TALUT', '53', '56', '-3.218333', '47.294333'),
(7222, 'NANTES-BOUGUENAIS', '52', '44', '-1.608833', '47.15'),
(7240, 'TOURS', '24', '37', '0.727333', '47.4445'),
(7255, 'BOURGES', '24', '18', '2.359833', '47.059167'),
(7280, 'DIJON-LONGVIC', '27', '21', '5.088333', '47.267833'),
(7299, 'BALE-MULHOUSE', '44', '68', '7.51', '47.614333'),
(7314, 'PTE DE CHASSIRON', '75', '17', '-1.4115', '46.046833'),
(7335, 'POITIERS-BIARD', '75', '86', '0.314333', '46.593833'),
(7434, 'LIMOGES-BELLEGARDE', '75', '87', '1.175', '45.861167'),
(7460, 'CLERMONT-FD', '84', '63', '3.149333', '45.786833'),
(7471, 'LE PUY-LOUDES', '84', '43', '3.764', '45.0745'),
(7481, 'LYON-ST EXUPERY', '84', '69', '5.077833', '45.7265'),
(7510, 'BORDEAUX-MERIGNAC', '75', '33', '-0.691333', '44.830667'),
(7535, 'GOURDON', '76', '46', '1.396667', '44.745'),
(7558, 'MILLAU', '76', '12', '3.0195', '44.1185'),
(7577, 'MONTELIMAR', '84', '26', '4.733', '44.581167'),
(7591, 'EMBRUN', '93', '05', '6.502333', '44.565667'),
(7607, 'MONT-DE-MARSAN', '75', '40', '-0.500167', '43.909833'),
(7621, 'TARBES-OSSUN', '76', '65', '0', '43.188'),
(7627, 'ST GIRONS', '76', '09', '1.106833', '43.005333'),
(7630, 'TOULOUSE-BLAGNAC', '76', '31', '1.378833', '43.621'),
(7643, 'MONTPELLIER', '76', '34', '3.963167', '43.577'),
(7650, 'MARIGNANE', '93', '13', '5.216', '43.437667'),
(7661, 'CAP CEPET', '93', '83', '5.940833', '43.079333'),
(7690, 'NICE', '93', '06', '7.209', '43.648833'),
(7747, 'PERPIGNAN', '76', '66', '2.872833', '42.737167'),
(7761, 'AJACCIO', '94', '2a', '8.792667', '41.918'),
(7790, 'BASTIA', '94', '2b', '9.485167', '42.540667'),
(61968, 'GLORIEUSES', '0', '0', '47.289667', '-11.582667'),
(61970, 'JUAN DE NOVA', '0', '0', '42.712', '-17.054667'),
(61972, 'EUROPA', '984', '984', '40.340667', '-22.344167'),
(61976, 'TROMELIN', '984', '984', '54.520667', '-15.887667'),
(61980, 'GILLOT-AEROPORT', '04', '974', '55.528667', '-20.8925'),
(61996, 'NOUVELLE AMSTERDAM', '0', '0', '77.569167', '-37.795167'),
(61997, 'CROZET', '0', '0', '51.856667', '-46.4325'),
(61998, 'KERGUELEN', '984', '984', '70.243333', '-49.352333'),
(67005, 'PAMANDZI', '06', '976', '45.282833', '-12.8055'),
(71805, 'ST-PIERRE', '975', '975', '-56.179167', '46.766333'),
(78890, 'LA DESIRADE METEO', '01', '971', '-61.004', '16.335'),
(78894, 'ST-BARTHELEMY METEO', '977', '977', '-62.852167', '17.9015'),
(78897, 'LE RAIZET AERO', '01', '971', '-61.516333', '16.264'),
(78922, 'TRINITE-CARAVEL', '02', '972', '-60.875333', '14.7745'),
(78925, 'LAMENTIN-AERO', '02', '972', '-60.995667', '14.595333'),
(81401, 'SAINT LAURENT', '03', '973', '-54.031667', '5.4855'),
(81405, 'CAYENNE-MATOURY', '03', '973', '-52.365333', '4.822333'),
(81408, 'SAINT GEORGES', '03', '973', '-51.804667', '3.890667'),
(81415, 'MARIPASOULA', '03', '973', '-54.028333', '3.640167'),
(89642, 'DUMONT D\'URVILLE', '0', '0', '140.001', '-66.663167');