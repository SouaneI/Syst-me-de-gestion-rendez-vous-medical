-- Création de la base de données
CREATE DATABASE medicare_system;

USE medicare_system;

-- Table des médecins
CREATE TABLE doctors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    speciality VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address VARCHAR(255),
    profile_image VARCHAR(255),
    experience_years INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des patients
CREATE TABLE patients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    date_of_birth DATE,
    address VARCHAR(255),
    medical_history TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des rendez-vous
CREATE TABLE appointments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    reason VARCHAR(255),
    status ENUM(
        'pending',
        'confirmed',
        'completed',
        'cancelled'
    ) DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients (id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors (id) ON DELETE CASCADE
);

-- Table des disponibilités des médecins
CREATE TABLE doctor_availability (
    id INT PRIMARY KEY AUTO_INCREMENT,
    doctor_id INT NOT NULL,
    day_of_week ENUM(
        'monday',
        'tuesday',
        'wednesday',
        'thursday',
        'friday',
        'saturday',
        'sunday'
    ),
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    is_available BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (doctor_id) REFERENCES doctors (id) ON DELETE CASCADE
);

-- Table des spécialités
CREATE TABLE specialities (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(50)
);

-- Insertion des spécialités par défaut
INSERT INTO
    specialities (name, description, icon)
VALUES (
        'Cardiologie',
        'Spécialité médicale qui traite les maladies du cœur et des vaisseaux sanguins',
        'fa-heartbeat'
    ),
    (
        'Neurologie',
        'Spécialité médicale qui traite les maladies du système nerveux',
        'fa-brain'
    ),
    (
        'Orthopédie',
        'Spécialité chirurgicale qui traite les affections de l\'appareil locomoteur',
        'fa-bone'
    ),
    (
        'Dermatologie',
        'Spécialité médicale qui traite les maladies de la peau',
        'fa-skin'
    ),
    (
        'Endocrinologie',
        'Spécialité qui traite les troubles hormonaux et les glandes endocrines',
        'fa-vial'
    ),
    (
        'Gastro-entérologie',
        'Spécialité qui traite les maladies du système digestif',
        'fa-stomach'
    ),
    (
        'Génétique médicale',
        'Spécialité qui traite les maladies d’origine génétique',
        'fa-dna'
    ),
    (
        'Gériatrie',
        'Spécialité médicale dédiée aux personnes âgées',
        'fa-blind'
    ),
    (
        'Hématologie',
        'Spécialité qui étudie le sang et ses maladies',
        'fa-tint'
    );

-- Insertion de médecins de test (mot de passe 123456 hashé)
INSERT INTO
    doctors (
        first_name,
        last_name,
        email,
        password,
        speciality,
        phone,
        experience_years
    )
VALUES (
        'Yaye Sophie',
        'Niang',
        'yayesophie.niang@rvsante.sn',
        '$2y$10$8.3EBKZGM4roohfwFPYDIOfPPJRpyxrMNClv86c9vfIpOSNOogzxK',
        'Cardiologie',
        '01.23.45.67.89',
        8
    ),
    (
        'Codou',
        'Ndour',
        'codou.ndour@rvsante.sn',
        '$2y$10$8.3EBKZGM4roohfwFPYDIOfPPJRpyxrMNClv86c9vfIpOSNOogzxK',
        'Neurologie',
        '01.23.45.67.90',
        12
    ),
    (
        'Ndeye Fatou',
        'Fall',
        'ndeyefatou.fall@rvsante.sn',
        '$2y$10$8.3EBKZGM4roohfwFPYDIOfPPJRpyxrMNClv86c9vfIpOSNOogzxK',
        'Orthopédie',
        '01.23.45.67.91',
        8
    );

-- Insertion d'un patient de test
INSERT INTO
    patients (
        first_name,
        last_name,
        email,
        password,
        phone,
        date_of_birth
    )
VALUES (
        'Yoro',
        'Dia',
        'yoro.dia@gmail.com',
        '$2y$10$8.3EBKZGM4roohfwFPYDIOfPPJRpyxrMNClv86c9vfIpOSNOogzxK',
        '06.12.34.56.78',
        '1985-03-15'
    );

-- Insertion des disponibilités pour les médecins
INSERT INTO
    doctor_availability (
        doctor_id,
        day_of_week,
        start_time,
        end_time
    )
VALUES (
        1,
        'monday',
        '09:00:00',
        '17:00:00'
    ),
    (
        1,
        'tuesday',
        '09:00:00',
        '17:00:00'
    ),
    (
        1,
        'wednesday',
        '09:00:00',
        '17:00:00'
    ),
    (
        1,
        'thursday',
        '09:00:00',
        '17:00:00'
    ),
    (
        1,
        'friday',
        '09:00:00',
        '17:00:00'
    ),
    (
        2,
        'monday',
        '08:30:00',
        '16:30:00'
    ),
    (
        2,
        'tuesday',
        '08:30:00',
        '16:30:00'
    ),
    (
        2,
        'wednesday',
        '08:30:00',
        '16:30:00'
    ),
    (
        2,
        'thursday',
        '08:30:00',
        '16:30:00'
    ),
    (
        2,
        'friday',
        '08:30:00',
        '16:30:00'
    ),
    (
        3,
        'monday',
        '10:00:00',
        '18:00:00'
    ),
    (
        3,
        'tuesday',
        '10:00:00',
        '18:00:00'
    ),
    (
        3,
        'wednesday',
        '10:00:00',
        '18:00:00'
    ),
    (
        3,
        'thursday',
        '10:00:00',
        '18:00:00'
    ),
    (
        3,
        'friday',
        '10:00:00',
        '18:00:00'
    );