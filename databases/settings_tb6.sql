CREATE TABLE settings
(
    id INT PRIMARY KEY,

    portal_name VARCHAR(255),

    portal_tagline VARCHAR(500),

    contact_email VARCHAR(255),

    contact_mobile VARCHAR(20),

    allow_registration ENUM('Yes','No')
    DEFAULT 'Yes',

    maintenance_mode ENUM('Yes','No')
    DEFAULT 'No'
);