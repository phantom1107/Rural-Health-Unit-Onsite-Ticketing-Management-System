-- RHU Nagcarlan Seed Data
-- Sample data for testing and initial setup

USE rhu;

-- Insert default super admin user
-- Password: admin123 (change this in production!)
INSERT INTO users (name, email, password, role, phone, is_active, email_verified_at) VALUES
('Super Administrator', 'admin@rhu-nagcarlan.com', '$argon2id$v=19$m=65536,t=4,p=3$dGVzdA$test', 'superadmin', '+639171234567', 1, NOW());

-- Insert sample staff users
INSERT INTO users (name, email, password, role, phone, is_active, email_verified_at) VALUES
('Dr. Maria Santos', 'dr.santos@rhu-nagcarlan.com', '$argon2id$v=19$m=65536,t=4,p=3$dGVzdA$test', 'doctor', '+639171234568', 1, NOW()),
('Nurse Juan Dela Cruz', 'nurse.delacruz@rhu-nagcarlan.com', '$argon2id$v=19$m=65536,t=4,p=3$dGVzdA$test', 'nurse', '+639171234569', 1, NOW()),
('Clerk Ana Reyes', 'clerk.reyes@rhu-nagcarlan.com', '$argon2id$v=19$m=65536,t=4,p=3$dGVzdA$test', 'clerk', '+639171234570', 1, NOW()),
('Admin Pedro Cruz', 'admin.cruz@rhu-nagcarlan.com', '$argon2id$v=19$m=65536,t=4,p=3$dGVzdA$test', 'admin', '+639171234571', 1, NOW());

-- Insert sample patients
INSERT INTO patients (first_name, last_name, middle_name, birthdate, gender, phone, email, address, barangay, patient_id) VALUES
('Juan', 'Santos', 'Cruz', '1985-03-15', 'male', '+639171234001', 'juan.santos@email.com', '123 Main Street', 'Poblacion', 'NAG-2024-001'),
('Maria', 'Garcia', 'Lopez', '1990-07-22', 'female', '+639171234002', 'maria.garcia@email.com', '456 Oak Avenue', 'San Francisco', 'NAG-2024-002'),
('Pedro', 'Reyes', 'Mendoza', '1978-11-08', 'male', '+639171234003', 'pedro.reyes@email.com', '789 Pine Street', 'San Isidro', 'NAG-2024-003'),
('Ana', 'Cruz', 'Torres', '1995-05-12', 'female', '+639171234004', 'ana.cruz@email.com', '321 Elm Street', 'San Roque', 'NAG-2024-004'),
('Luis', 'Mendoza', 'Santos', '1982-09-30', 'male', '+639171234005', 'luis.mendoza@email.com', '654 Maple Avenue', 'San Antonio', 'NAG-2024-005');

-- Insert sample tickets for today
INSERT INTO tickets (ticket_no, patient_id, status, priority, service_type, created_at, estimate_wait_minutes) VALUES
('NAG-20241201-001', 1, 'waiting', 1, 'consultation', NOW() - INTERVAL 30 MINUTE, 15),
('NAG-20241201-002', 2, 'called', 1, 'vaccination', NOW() - INTERVAL 25 MINUTE, 10),
('NAG-20241201-003', 3, 'serving', 2, 'consultation', NOW() - INTERVAL 20 MINUTE, 5),
('NAG-20241201-004', 4, 'waiting', 1, 'prenatal', NOW() - INTERVAL 15 MINUTE, 20),
('NAG-20241201-005', 5, 'served', 1, 'consultation', NOW() - INTERVAL 45 MINUTE, 0);

-- Insert sample appointments
INSERT INTO appointments (patient_id, scheduled_at, status, created_by, notes) VALUES
(1, NOW() + INTERVAL 1 DAY, 'scheduled', 1, 'Follow-up consultation'),
(2, NOW() + INTERVAL 2 DAY, 'confirmed', 1, 'Vaccination appointment'),
(3, NOW() + INTERVAL 3 DAY, 'scheduled', 1, 'Regular check-up');

-- Insert sample visits
INSERT INTO visits (patient_id, ticket_id, provider_id, vitals, diagnosis, prescription, notes) VALUES
(5, 5, 2, '{"bp": "120/80", "temp": "36.5", "weight": "70kg", "height": "170cm"}', 'Hypertension', 'Losartan 50mg once daily', 'Patient advised to maintain low-salt diet and regular exercise'),
(1, 1, 2, '{"bp": "110/70", "temp": "36.8", "weight": "65kg", "height": "165cm"}', 'Common cold', 'Paracetamol 500mg as needed', 'Rest and plenty of fluids recommended');

-- Insert sample notifications
INSERT INTO notifications (type, recipient, subject, message, status, sent_at) VALUES
('email', 'juan.santos@email.com', 'Your Queue Ticket', 'Your ticket NAG-20241201-001 is ready. Estimated wait time: 15 minutes.', 'sent', NOW() - INTERVAL 30 MINUTE),
('email', 'maria.garcia@email.com', 'Your Queue Ticket', 'Your ticket NAG-20241201-002 is ready. Estimated wait time: 10 minutes.', 'sent', NOW() - INTERVAL 25 MINUTE);

-- Insert sample audit logs
INSERT INTO audit_logs (user_id, action, table_name, record_id, ip_address, user_agent, created_at) VALUES
(1, 'login', 'users', 1, '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', NOW() - INTERVAL 1 HOUR),
(1, 'create', 'patients', 1, '192.168.1.100', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', NOW() - INTERVAL 2 HOUR),
(2, 'update', 'tickets', 2, '192.168.1.101', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', NOW() - INTERVAL 30 MINUTE);
