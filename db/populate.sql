-- Password for all is 'password'
INSERT INTO users (name, email, password, role, created_at) VALUES 
('Mario Rossi', 'mario.rossi@studio.unibo.it', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', DATE_SUB(NOW(), INTERVAL 1 YEAR)),
('Luigi Verdi', 'luigi.verdi@studio.unibo.it', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user', DATE_SUB(NOW(), INTERVAL 1 YEAR));

-- Users IDs:
-- 1: Admin
-- 2: Mario Rossi
-- 3: Luigi Verdi

INSERT INTO found_items (user_id, category, description, location_found, current_location, date_found, status, created_at, photo_path) VALUES 
-- Item 1: Pending
(2, 'Elettronica', 'Auricolari Bluetooth neri', 'Aula 3', 'Segreteria', DATE_SUB(NOW(), INTERVAL 1 DAY), 'pending', DATE_SUB(NOW(), INTERVAL 1 DAY), 'assets/uploads/bluetooth_earphones_1767956321164.png'),

-- Item 2: Approved
(3, 'Altro', 'Libro di Fisica 1', 'Biblioteca', 'Oggetti Smarriti', DATE_SUB(NOW(), INTERVAL 3 DAY), 'approved', DATE_SUB(NOW(), INTERVAL 3 DAY), 'assets/uploads/physics_book_1767956335115.png'),

-- Item 3: Rejected
(2, 'Altro', 'Panino ammuffito', 'Mensa', 'Cestino', DATE_SUB(NOW(), INTERVAL 5 DAY), 'rejected', DATE_SUB(NOW(), INTERVAL 5 DAY), 'assets/uploads/moldy_sandwich_1767956349775.png'),

-- Item 4: Claimed
(3, 'Abbigliamento', 'Sciarpa rossa', 'Ingresso', 'Consegnato al proprietario', DATE_SUB(NOW(), INTERVAL 10 DAY), 'claimed', DATE_SUB(NOW(), INTERVAL 10 DAY), 'assets/uploads/red_scarf_1767956370482.png'),

-- Item 5: Old Item
(2, 'Altro', 'Ombrello blu', 'Porticato', 'Magazzino', DATE_SUB(NOW(), INTERVAL 7 MONTH), 'approved', DATE_SUB(NOW(), INTERVAL 7 MONTH), 'assets/uploads/blue_umbrella_1767956383570.png'),

-- Item 6: Matched
(3, 'Chiavi', 'Chiavi con portachiavi rosso', 'Parcheggio', 'Portineria', DATE_SUB(NOW(), INTERVAL 1 DAY), 'matched', DATE_SUB(NOW(), INTERVAL 1 DAY), 'assets/uploads/keys_keychain_1767956397626.png');

INSERT INTO lost_items (user_id, category, description, location_lost, date_lost, status, found_item_id, created_at) VALUES 
(2, 'Altro', 'Libro di Fisica Halliday', 'Biblioteca', DATE_SUB(NOW(), INTERVAL 4 DAY), 'open', NULL, DATE_SUB(NOW(), INTERVAL 4 DAY)),

(3, 'Elettronica', 'Tablet Samsung', 'Aula Studio', DATE_SUB(NOW(), INTERVAL 2 HOUR), 'open', NULL, DATE_SUB(NOW(), INTERVAL 2 HOUR)),

(2, 'Abbigliamento', 'Sciarpa di lana rossa', 'Ingresso', DATE_SUB(NOW(), INTERVAL 11 DAY), 'resolved', 4, DATE_SUB(NOW(), INTERVAL 11 DAY)),

(2, 'Chiavi', 'Mazzo di chiavi', 'Parcheggio', DATE_SUB(NOW(), INTERVAL 2 DAY), 'matched', 6, DATE_SUB(NOW(), INTERVAL 2 DAY));

INSERT INTO public_claims (user_id, found_item_id, request_date, status) VALUES 
(3, 5, NOW(), 'pending');
