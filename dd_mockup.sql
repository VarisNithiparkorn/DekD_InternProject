drop database DekD_novel;
create database DekD_novel;
use DekD_novel;
create table writers(
writerId int primary key,
writerName varchar(200) not null);
create table books(
bookId int primary key,
bookName varchar(200) not null,
bookType varchar(20) not null,
chapters int,
writerId int,
markChapter int,
foreign key (writerId) references writers(writerId));

INSERT INTO writers (writerId, writerName) VALUES
(1, 'William Shakespeare'),
(2, 'Jane Austen'),
(3, 'Mark Twain'),
(4, 'Charles Dickens'),
(5, 'Leo Tolstoy'),
(6, 'George Orwell'),
(7, 'J.K. Rowling'),
(8, 'Agatha Christie'),
(9, 'Ernest Hemingway'),
(10, 'Stephen King');

INSERT INTO books (bookId, bookName, bookType, chapters, writerId) VALUES
-- William Shakespeare
(1, 'Hamlet', 'Play', 5, 1),
(2, 'Macbeth', 'Play', 5, 1),
(3, 'Romeo and Juliet', 'Play', 5, 1),
(4, 'Othello', 'Play', 5, 1),
(5, 'King Lear', 'Play', 5, 1),

-- Jane Austen
(6, 'Pride and Prejudice', 'Novel', 61, 2),
(7, 'Sense and Sensibility', 'Novel', 50, 2),
(8, 'Emma', 'Novel', 55, 2),
(9, 'Mansfield Park', 'Novel', 48, 2),
(10, 'Persuasion', 'Novel', 24, 2),

-- Mark Twain
(11, 'Adventures of Huckleberry Finn', 'Novel', 43, 3),
(12, 'The Adventures of Tom Sawyer', 'Novel', 35, 3),
(13, 'A Connecticut Yankee in King Arthur''s Court', 'Novel', 45, 3),
(14, 'Life on the Mississippi', 'Memoir', 60, 3),
(15, 'The Prince and the Pauper', 'Novel', 33, 3),

-- Charles Dickens
(16, 'Oliver Twist', 'Novel', 53, 4),
(17, 'David Copperfield', 'Novel', 64, 4),
(18, 'Great Expectations', 'Novel', 59, 4),
(19, 'A Tale of Two Cities', 'Novel', 45, 4),
(20, 'Bleak House', 'Novel', 67, 4),

-- Leo Tolstoy
(21, 'War and Peace', 'Novel', 365, 5),
(22, 'Anna Karenina', 'Novel', 240, 5),
(23, 'Resurrection', 'Novel', 19, 5),
(24, 'The Cossacks', 'Novel', 10, 5),
(25, 'The Death of Ivan Ilyich', 'Novella', 12, 5),

-- George Orwell
(26, '1984', 'Dystopian', 24, 6),
(27, 'Animal Farm', 'Satire', 10, 6),
(28, 'Homage to Catalonia', 'Memoir', 20, 6),
(29, 'Down and Out in Paris and London', 'Memoir', 38, 6),
(30, 'Keep the Aspidistra Flying', 'Novel', 20, 6),

-- J.K. Rowling
(31, 'Harry Potter and the Philosopher''s Stone', 'Fantasy', 17, 7),
(32, 'Harry Potter and the Chamber of Secrets', 'Fantasy', 18, 7),
(33, 'Harry Potter and the Prisoner of Azkaban', 'Fantasy', 22, 7),
(34, 'Harry Potter and the Goblet of Fire', 'Fantasy', 37, 7),
(35, 'Harry Potter and the Order of the Phoenix', 'Fantasy', 38, 7),

-- Agatha Christie
(36, 'Murder on the Orient Express', 'Mystery', 15, 8),
(37, 'And Then There Were None', 'Mystery', 10, 8),
(38, 'The ABC Murders', 'Mystery', 27, 8),
(39, 'Death on the Nile', 'Mystery', 30, 8),
(40, 'The Murder of Roger Ackroyd', 'Mystery', 27, 8),

-- Ernest Hemingway
(41, 'The Old Man and the Sea', 'Novel', 5, 9),
(42, 'A Farewell to Arms', 'Novel', 41, 9),
(43, 'For Whom the Bell Tolls', 'Novel', 43, 9),
(44, 'The Sun Also Rises', 'Novel', 19, 9),
(45, 'In Our Time', 'Short Stories', 15, 9),

-- Stephen King
(46, 'The Shining', 'Horror', 58, 10),
(47, 'It', 'Horror', 48, 10),
(48, 'Carrie', 'Horror', 20, 10),
(49, 'Misery', 'Horror', 30, 10),
(50, 'The Green Mile', 'Drama', 6, 10);
select * from books;