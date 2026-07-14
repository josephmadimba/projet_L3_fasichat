-- Table des utilisateurs (rappel simplifié)
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('etudiant', 'enseignant', 'assistant', 'doyen', 'vice_doyen', 'apparitaire') NOT NULL,
    promotion_id INT NULL,
    departement VARCHAR(100) NULL
    -- + autres colonnes si besoin
);

-- Table des convocations
CREATE TABLE IF NOT EXISTS convocations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expediteur_id INT NOT NULL,                -- Doyen ou Vice-Doyen
    objet VARCHAR(255) NOT NULL,               -- Objet de la réunion
    date_heure DATETIME NOT NULL,              -- Date et heure prévues
    lieu_ou_lien VARCHAR(255) NOT NULL,        -- Lieu ou lien de réunion en ligne
    message_explicatif TEXT NULL,              -- Message explicatif facultatif
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_conv_expediteur
        FOREIGN KEY (expediteur_id) REFERENCES utilisateurs(id)
        ON DELETE CASCADE
);

-- Table pivot pour les destinataires d'une convocation
CREATE TABLE IF NOT EXISTS destinataires_convocation (
    convocation_id INT NOT NULL,
    utilisateur_id INT NOT NULL,               -- Enseignant ou Assistant
    vu TINYINT(1) DEFAULT 0,                   -- 0 = non lu, 1 = lu (optionnel)

    PRIMARY KEY (convocation_id, utilisateur_id),

    CONSTRAINT fk_dest_conv
        FOREIGN KEY (convocation_id) REFERENCES convocations(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_dest_user
        FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expediteur_id INT NOT NULL,
    destinataire_id INT NOT NULL,
    type ENUM('prive', 'public') NOT NULL,
    contenu TEXT NOT NULL,
    date_envoi DATETIME NOT NULL,
    promotion_id INT NULL, -- utilisé pour les messages publics
    confidentiel TINYINT(1) DEFAULT 0, -- 1 pour les messages strictement confidentiels (Doyen <-> ViceDoyen)

    CONSTRAINT fk_msg_expediteur
        FOREIGN KEY (expediteur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,

    CONSTRAINT fk_msg_destinataire
        FOREIGN KEY (destinataire_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);-- Table des fichiers attachés aux messages
CREATE TABLE IF NOT EXISTS fichiers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    message_id INT NOT NULL,
    nom_original VARCHAR(255) NOT NULL,
    nom_stocke VARCHAR(255) NOT NULL,
    chemin VARCHAR(255) NOT NULL,
    type_mime VARCHAR(100) NOT NULL,
    taille_octets INT NOT NULL,
    date_ajout DATETIME NOT NULL,
    CONSTRAINT fk_fichiers_message FOREIGN KEY (message_id) REFERENCES messages(id) ON DELETE CASCADE
);

-- Migration de compatibilité si la colonne manque sur une base existante
ALTER TABLE fichiers ADD COLUMN IF NOT EXISTS date_ajout DATETIME NULL;
