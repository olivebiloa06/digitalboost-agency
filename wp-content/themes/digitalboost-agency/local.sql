CREATE TABLE wp_digitalboost_leads (
    id INT NOT NULL AUTO_INCREMENT,
    entreprise VARCHAR(255) NOT NULL,
    nom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telephone VARCHAR(50),
    service_demande VARCHAR(150),
    budget VARCHAR(100),
    delai VARCHAR(100),
    message TEXT,
    statut VARCHAR(100) DEFAULT 'Nouveau',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);