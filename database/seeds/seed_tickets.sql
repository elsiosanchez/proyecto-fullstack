-- seed_tickets.sql

INSERT INTO tickets (titulo, descripcion, usuario_id, prioridad, estado, categoria) VALUES
('Cannot login', 'I am unable to login with my credentials.', 3, 'alta', 'abierto', 'soporte'),
('Feature request: Dark Mode', 'Please add a dark mode to the application.', 4, 'baja', 'abierto', 'feature'),
('Spelling mistake on homepage', 'There is a typo in the welcome message.', 5, 'media', 'en_proceso', 'bug'),
('How to change my password?', 'I forgot my password and need to reset it.', 6, 'media', 'abierto', 'consulta'),
('The app is slow', 'The user list takes a long time to load.', 7, 'alta', 'cerrado', 'soporte'),
('Cannot create publication', 'I get an error when trying to save a new post.', 2, 'alta', 'abierto', 'bug'),
('Request for API documentation', 'Where can I find the API docs?', 8, 'baja', 'cerrado', 'consulta'),
('The ticket status colors are confusing', 'Maybe use a different color scheme.', 9, 'baja', 'abierto', 'feature'),
('My profile information is wrong', 'I cannot update my name.', 10, 'media', 'en_proceso', 'soporte'),
('Filter by date is not working', 'The date filter for publications does nothing.', 3, 'alta', 'abierto', 'bug'),
('Pagination issue', 'The pagination on the tickets page is broken.', 4, 'media', 'cerrado', 'bug'),
('Export to CSV feature', 'It would be great to export users to a CSV file.', 1, 'baja', 'abierto', 'feature'),
('Session timeout is too short', 'I get logged out too frequently.', 5, 'media', 'en_proceso', 'soporte'),
('Incorrect user role', 'My role should be editor, not user.', 6, 'alta', 'abierto', 'soporte'),
('Image upload fails', 'I cannot upload an image for my publication.', 2, 'alta', 'cerrado', 'bug');
