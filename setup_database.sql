-- Zembra Rent A Car Database Setup
-- Run this script in phpMyAdmin to create the complete database structure

CREATE DATABASE IF NOT EXISTS zembra_rent;
USE zembra_rent;

-- Table for storing car information
CREATE TABLE voitures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marque VARCHAR(50) NOT NULL,
    modele VARCHAR(50) NOT NULL,
    categorie VARCHAR(50),
    disponibilite ENUM('Disponible', 'Indisponible') DEFAULT 'Disponible',
    image VARCHAR(255)
);

-- Table for storing reservations
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    cin VARCHAR(50) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    voiture VARCHAR(100) NOT NULL,
    immatricule VARCHAR(20) NOT NULL,
    prixJour DECIMAL(10,2) NOT NULL,
    dateDebut DATE NOT NULL,
    dateFin DATE NOT NULL,
    nbJours INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample car data
INSERT INTO voitures (marque, modele, categorie, disponibilite, image) VALUES
('Kia', 'Picanto', 'Économique', 'Disponible', 'picanto.jpg'),
('Renault', 'Clio', 'Économique', 'Disponible', 'clio.jpg'),
('Dacia', 'Sandero', 'Économique', 'Disponible', 'daica.png'),
('Hyundai', 'i10', 'Économique', 'Disponible', 'i10.png'),
('Hyundai', 'i20', 'Compacte', 'Disponible', 'i20.jpg'),
('Seat', 'Ibiza', 'Compacte', 'Disponible', 'ibiza.jpg'),
('Kia', 'Rio', 'Compacte', 'Disponible', 'kia rio.jpg'),
('Kia', 'Stonic', 'SUV', 'Disponible', 'kia stonic.jpg'),
('Suzuki', 'Swift', 'Compacte', 'Disponible', 'suzuki.png'),
('Suzuki', 'Dzire', 'Berline', 'Disponible', 'dzirer.jpg'),
('MG', 'MG3', 'Compacte', 'Disponible', 'mg3.jpg'),
('Volkswagen', 'Virtus', 'Berline', 'Disponible', 'virtus.jpg');

-- Show success message
SELECT 'Database zembra_rent created successfully!' as Status;
SELECT COUNT(*) as 'Cars Added' FROM voitures;
SELECT COUNT(*) as 'Reservations Table Ready' FROM reservations;