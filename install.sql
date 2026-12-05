-- ============================================
-- INSTALLATION DE L'ANNUAIRE BURKINA
-- ============================================

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS annuaire_bf 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE annuaire_bf;

-- ============================================
-- TABLE DES CATÉGORIES
-- ============================================
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    parent_id INT DEFAULT 0,
    description TEXT,
    icon VARCHAR(50) DEFAULT 'bi-building',
    image VARCHAR(255),
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_parent (parent_id),
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE DES ENTREPRISES / SITES
-- ============================================
CREATE TABLE listings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description TEXT,
    long_description LONGTEXT,
    website_url VARCHAR(255),
    email VARCHAR(100),
    phone VARCHAR(50),
    whatsapp VARCHAR(50),
    address TEXT,
    city VARCHAR(100),
    province VARCHAR(100),
    region VARCHAR(100),
    category_id INT,
    logo VARCHAR(255),
    featured_image VARCHAR(255),
    status ENUM('pending', 'active', 'inactive') DEFAULT 'pending',
    is_featured BOOLEAN DEFAULT FALSE,
    is_verified BOOLEAN DEFAULT FALSE,
    views INT DEFAULT 0,
    social_facebook VARCHAR(255),
    social_twitter VARCHAR(255),
    social_instagram VARCHAR(255),
    social_linkedin VARCHAR(255),
    social_youtube VARCHAR(255),
    opening_hours TEXT,
    created_by INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_category (category_id),
    INDEX idx_status (status),
    INDEX idx_slug (slug),
    INDEX idx_featured (is_featured)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE DES RELATIONS (CATÉGORIES MULTIPLES)
-- ============================================
CREATE TABLE listing_categories (
    listing_id INT,
    category_id INT,
    PRIMARY KEY (listing_id, category_id),
    FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE DES IMAGES (GALERIE)
-- ============================================
CREATE TABLE gallery (
    id INT PRIMARY KEY AUTO_INCREMENT,
    listing_id INT,
    image_url VARCHAR(255) NOT NULL,
    caption VARCHAR(255),
    sort_order INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE,
    INDEX idx_listing (listing_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE DES UTILISATEURS
-- ============================================
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(50),
    role ENUM('admin', 'editor', 'contributor') DEFAULT 'editor',
    is_active BOOLEAN DEFAULT TRUE,
    last_login DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE listings
    ADD CONSTRAINT fk_listings_created_by
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL;

-- ============================================
-- TABLE DES SESSIONS (OPTIONNEL)
-- ============================================
CREATE TABLE sessions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    session_id VARCHAR(255) UNIQUE NOT NULL,
    user_id INT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_session (session_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABLE DES STATISTIQUES (OPTIONNEL)
-- ============================================
CREATE TABLE statistics (
    id INT PRIMARY KEY AUTO_INCREMENT,
    listing_id INT,
    date DATE,
    views INT DEFAULT 0,
    clicks INT DEFAULT 0,
    FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE,
    INDEX idx_listing_date (listing_id, date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- INSERTION DES CATÉGORIES DE BASE
-- ============================================
INSERT INTO categories (name, slug, description, icon) VALUES
('Entreprises & Services', 'entreprises-services', 'Toutes les entreprises burkinabè', 'bi-building'),
('Sites web & Médias', 'sites-web-medias', 'Sites web, blogs et médias du Burkina', 'bi-globe'),
('Institutions & Organismes', 'institutions-organismes', 'Institutions publiques, ONG et associations', 'bi-bank'),
('Alimentation & Agroalimentaire', 'alimentation-agroalimentaire', 'Production, transformation et distribution alimentaire', 'bi-shop'),
('BTP & Construction', 'btp-construction', 'Bâtiment, travaux publics et matériaux', 'bi-tools'),
('Santé & Médical', 'sante-medical', 'Hôpitaux, cliniques et professionnels de santé', 'bi-heart-pulse'),
('Éducation & Formation', 'education-formation', 'Écoles, universités et centres de formation', 'bi-mortarboard'),
('Commerce & Distribution', 'commerce-distribution', 'Commerces, boutiques et distributeurs', 'bi-cart'),
('Transport & Logistique', 'transport-logistique', 'Transport de personnes et de marchandises', 'bi-truck'),
('Télécommunications & IT', 'telecommunications-it', 'Internet, téléphonie et services informatiques', 'bi-wifi'),
('Banques & Assurance', 'banques-assurance', 'Banques, microfinance et assurances', 'bi-bank');

-- ============================================
-- INSERTION DE L'UTILISATEUR ADMIN
-- Mot de passe : admin123 (hashé avec password_hash)
-- ============================================
INSERT INTO users (username, email, password, full_name, role) 
VALUES (
    'admin', 
    'admin@annuaire.bf', 
    '$2y$12$QBJSjQhL4pnoTv62Pr0Ka.Pv175zo/31UpBBBXQtxibDBd.X98qKG',
    'Administrateur',
    'admin'
);

-- ============================================
-- INSERTION DE QUELQUES ENTREPRISES EXEMPLES
-- ============================================
INSERT INTO listings (name, slug, description, website_url, email, phone, address, city, category_id, status, is_featured) VALUES
('Orange Burkina', 'orange-burkina', 'Opérateur de télécommunications au Burkina Faso', 'https://www.orange.bf', 'contact@orange.bf', '+226 70 00 00 00', 'Avenue de la Grande Mosquée', 'Ouagadougou', 10, 'active', TRUE),
('Ecobank Burkina', 'ecobank-burkina', 'Banque panafricaine présente au Burkina Faso', 'https://www.ecobank.com/bf', 'contact@ecobank.bf', '+226 80 00 00 00', 'Boulevard du 11 Décembre', 'Ouagadougou', 11, 'active', TRUE),
('Faso TV', 'faso-tv', 'Chaîne de télévision burkinabè', 'https://www.fasotv.bf', 'info@fasotv.bf', '+226 50 00 00 00', 'Avenue du Président Thomas Sankara', 'Ouagadougou', 2, 'active', FALSE),
('Burkina24', 'burkina24', 'Portail d\'information en ligne', 'https://www.burkina24.com', 'contact@burkina24.com', '+226 25 00 00 00', 'Quartier Dapoya', 'Ouagadougou', 2, 'active', FALSE),
('Air Burkina', 'air-burkina', 'Compagnie aérienne nationale', 'https://www.air-burkina.com', 'contact@air-burkina.com', '+226 40 00 00 00', 'Aéroport International de Ouagadougou', 'Ouagadougou', 9, 'active', TRUE);