
-- SafeHome Pet Adoption System
-- Member 3: Adoption Management

CREATE TABLE IF NOT EXISTS adoption_requests (

    request_id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    pet_id INT NOT NULL,

    applicant_name VARCHAR(100) NOT NULL,

    applicant_email VARCHAR(150) NOT NULL,

    phone VARCHAR(20) NOT NULL,

    address TEXT NOT NULL,

    reason TEXT NOT NULL,

    request_status VARCHAR(20) NOT NULL DEFAULT 'Pending',

    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_adoption_pet
        FOREIGN KEY (pet_id)
        REFERENCES Pets(pet_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
