-- Fix password hashes for all demo users
-- Password: password123
-- Hash: $2y$10$kwH0Im5yhdxczLucJnzxzeIrTGTXNe/rQsEnN1/qXH572Y0w4of3y

UPDATE users SET password = '$2y$10$kwH0Im5yhdxczLucJnzxzeIrTGTXNe/rQsEnN1/qXH572Y0w4of3y' WHERE nama = 'Administrator';
UPDATE users SET password = '$2y$10$kwH0Im5yhdxczLucJnzxzeIrTGTXNe/rQsEnN1/qXH572Y0w4of3y' WHERE nama = 'User Demo';
UPDATE users SET password = '$2y$10$kwH0Im5yhdxczLucJnzxzeIrTGTXNe/rQsEnN1/qXH572Y0w4of3y' WHERE nama = 'GA Demo';
UPDATE users SET password = '$2y$10$kwH0Im5yhdxczLucJnzxzeIrTGTXNe/rQsEnN1/qXH572Y0w4of3y' WHERE nama = 'ER Demo';

SELECT nama, LEFT(password, 20) as hash_preview FROM users;
