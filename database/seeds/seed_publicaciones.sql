-- seed_publicaciones.sql

INSERT INTO publicaciones (titulo, contenido, autor_id, estado) VALUES
('First Post', 'This is the content of the first post.', 1, 'publicado'),
('Second Post', 'This is the content of the second post.', 2, 'publicado'),
('Draft Post', 'This is a draft.', 1, 'borrador'),
('Another Published Post', 'Content here.', 3, 'publicado'),
('Vue 3 is awesome', 'Exploring the new features of Vue 3.', 2, 'publicado'),
('PHP 8.2 new features', 'A look into the latest PHP version.', 1, 'publicado'),
('Getting started with Docker', 'How to containerize your applications.', 4, 'publicado'),
('Understanding Pinia', 'The new state management for Vue.', 5, 'publicado'),
('REST API Design Best Practices', 'Tips for designing a clean API.', 6, 'publicado'),
('Introduction to Nuxt UI', 'Building beautiful interfaces quickly.', 1, 'borrador'),
('PostgreSQL vs MySQL', 'A detailed comparison.', 7, 'publicado'),
('Secure password hashing', 'Why bcrypt is a good choice.', 8, 'publicado'),
('Full-stack development guide', 'A to Z guide for beginners.', 9, 'publicado'),
('The importance of database seeding', 'Why test data is crucial.', 10, 'publicado'),
('Advanced SQL queries', 'Optimizing your database calls.', 1, 'publicado'),
('Learning Tailwind CSS', 'A utility-first CSS framework.', 2, 'borrador'),
('My experience with Vue Router', 'Client-side routing made easy.', 3, 'publicado'),
('Building a blog with Nuxt', 'A step-by-step tutorial.', 4, 'publicado'),
('Container orchestration with Compose', 'Managing multi-container apps.', 5, 'publicado'),
('Final thoughts on the project', 'This is the last test post.', 1, 'publicado');
