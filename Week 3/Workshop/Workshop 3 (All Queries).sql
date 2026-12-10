-- DDL:
-- Creating Table 'Level'
CREATE TABLE Level (
    LevelID INT AUTO_INCREMENT PRIMARY KEY,
    LevelName VARCHAR(30) NOT NULL UNIQUE
);

-- Creating Table 'Course'
CREATE TABLE Course (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    Title VARCHAR(150) NOT NULL,
    Description TEXT NOT NULL,
    ImagePath VARCHAR(255),
    ImageAlt VARCHAR(255),
    LengthWeeks INT NOT NULL,
    ModuleCount INT NOT NULL,
    Link VARCHAR(255),
    LevelID INT NOT NULL,
    FOREIGN KEY (LevelID) REFERENCES Level(LevelID)
);

-- Creating Table 'CourseFeature'
CREATE TABLE CourseFeature (
    FeatureID INT AUTO_INCREMENT PRIMARY KEY,
    CourseID INT NOT NULL,
    FeatureText VARCHAR(150) NOT NULL,
    FOREIGN KEY (CourseID) REFERENCES Course(CourseID) ON DELETE CASCADE
);

-- Creating Table 'Resource'
CREATE TABLE Resource (
    ResourceID INT AUTO_INCREMENT PRIMARY KEY,
    CourseID INT NOT NULL,
    Name VARCHAR(150) NOT NULL,
    Url VARCHAR(255) NOT NULL,
    Description VARCHAR(255),
    ResourceType VARCHAR(30) NOT NULL,
    FOREIGN KEY (CourseID) REFERENCES Course(CourseID) ON DELETE CASCADE
);




-- DML: 
-- Level:
INSERT INTO Level (LevelID, LevelName) VALUES
    (1, 'Beginner'),
    (2, 'Intermediate'),
    (3, 'Advanced');

-- Course:
INSERT INTO Course (CourseID, Title, Description, ImagePath, ImageAlt, LengthWeeks, ModuleCount, Link, LevelID) VALUES
    (1, 'Web Development Basics',
        'Learn how HTML, CSS, and JavaScript work together to build modern websites.',
        'images/web-dev.webp', 'Laptop screen showing HTML and CSS code in an editor',
        6, 8, 'https://developer.mozilla.org/en-US/docs/Learn', 1),
    (2, 'Study Skills and Time Management',
        'Build habits that help you plan assignments, avoid last-minute stress, and retain what you learn.',
        'images/study-skills.webp', 'Open notebook and planner on a desk',
        4, 5, 'https://www.coursera.org/learn/learning-how-to-learn', 1),
    (3, 'Data Structures and Algorithms',
        'Understand arrays, trees, and graphs, and learn how to analyse the efficiency of your code.',
        'images/algorithms.webp', 'Diagram of a tree data structure',
        10, 10, 'https://www.khanacademy.org/computing/computer-science/algorithms', 2),
    (4, 'Server-Side Development with PHP',
        'Store data in arrays, loop over it, and build pages that change with every request.',
        'images/php.webp', 'Abstract illustration of code lines on a dark panel',
        8, 8, 'https://www.php.net/manual/en/', 2),
    (5, 'Advanced JavaScript',
        'Go deeper with closures, asynchronous code, modules, and working with APIs.',
        'images/javascript.webp', 'Abstract illustration of nested curly braces',
        8, 9, 'https://developer.mozilla.org/en-US/docs/Web/JavaScript', 3),
    (6, 'Software Architecture and Design Patterns',
        'Learn how to structure larger applications so they stay easy to change and test.',
        'images/architecture.webp', 'Abstract illustration of connected boxes forming a system diagram',
        10, 10, 'https://refactoring.guru/design-patterns', 3);

-- CourseFeature:
INSERT INTO CourseFeature (FeatureID, CourseID, FeatureText) VALUES
    (1, 1, 'Includes a final project'),
    (2, 1, 'Beginner-friendly exercises'),
    (3, 2, 'Printable planners'),
    (4, 3, 'Weekly problem sets'),
    (5, 4, 'Hands-on workshops'),
    (6, 4, 'Deploy to the college server'),
    (7, 5, 'API project'),
    (8, 6, 'Case studies');

-- Resource:
INSERT INTO Resource (ResourceID, CourseID, Name, Url, Description, ResourceType) VALUES
    (1, 1, 'MDN Web Docs', 'https://developer.mozilla.org/', 'The reference for web technologies.', 'Reference'),
    (2, 1, 'freeCodeCamp', 'https://www.freecodecamp.org/', 'Free interactive coding lessons.', 'Interactive'),
    (3, 1, 'CSS-Tricks Flexbox Guide', 'https://css-tricks.com/snippets/css/a-guide-to-flexbox/', 'A visual cheat sheet for Flexbox.', 'Cheat sheet'),
    (4, 2, 'Pomodoro Technique Guide', 'https://www.todoist.com/productivity-methods/pomodoro-technique', 'Work in short focused blocks with breaks.', 'Article'),
    (5, 3, 'VisuAlgo', 'https://visualgo.net/', 'Animated visualisations of data structures and algorithms.', 'Interactive'),
    (6, 3, 'Big-O Cheat Sheet', 'https://www.bigocheatsheet.com/', 'Time and space complexity at a glance.', 'Cheat sheet'),
    (7, 4, 'PHP: The Right Way', 'https://phptherightway.com/', 'Modern PHP best practices in one place.', 'Guide'),
    (8, 4, 'W3Schools PHP Tutorial', 'https://www.w3schools.com/php/', 'Short PHP lessons with a try-it editor.', 'Interactive'),
    (9, 5, 'JavaScript.info', 'https://javascript.info/', 'A detailed modern JavaScript tutorial.', 'Guide');




-- JOINS
-- INNER JOIN 1:
SELECT r.Name AS ResourceName,
       r.ResourceType,
       c.Title AS CourseTitle,
       l.LevelName
FROM Resource r
INNER JOIN Course c ON r.CourseID = c.CourseID
INNER JOIN Level l ON c.LevelID = l.LevelID
ORDER BY c.Title, r.Name;

-- INNER JOIN 2:
SELECT c.Title AS CourseTitle,
       r.Name AS ResourceName
FROM Course c
JOIN Resource r ON c.CourseID = r.CourseID;


-- LEFT JOIN 1:
SELECT c.Title AS CourseTitle,
       r.Name AS ResourceName
FROM Course c
LEFT JOIN Resource r ON c.CourseID = r.CourseID;

-- LEFT JOIN 2:
SELECT c.Title AS CourseWithoutResources
FROM Course c
LEFT JOIN Resource r ON c.CourseID = r.CourseID
WHERE r.ResourceID IS NULL;




-- VIEWS
CREATE VIEW course_details AS
SELECT c.CourseID,
       c.Title,
       c.Description,
       c.ImagePath,
       c.ImageAlt,
       l.LevelName,
       c.DurationWeeks,
       c.ModuleCount,
       c.Link
FROM Course c
INNER JOIN Level l ON c.LevelID = l.LevelID;

-- Beginner Courses only:
SELECT Title, DurationWeeks
FROM course_details
WHERE LevelName='Beginner';




-- AGGREGATE FUNCTIONS & GROUP BY:
-- Resources for each Course:
SELECT c.Title AS CourseTitle,
       COUNT(r.ResourceID) AS ResourceCount
FROM Course c
LEFT JOIN Resource r ON c.CourseID = r.CourseID
GROUP BY c.CourseID, c.Title
ORDER BY ResourceCount DESC;

-- Per level: number of courses, total weeks and average course length:
SELECT l.LevelName,
       COUNT(*) AS CourseCount,
       SUM(c. DurationWeeks) AS TotalWeeks,
       ROUND(AVG(c.DurationWeeks), 1) AS AverageWeeks
FROM Course c
INNER JOIN Level l ON c.LevelID = l.LevelID
GROUP BY l.LevelID, l.LevelName
ORDER BY l.LevelID;




-- CTE
-- Courses with ResourceCount < AVG(ResourceCount):
WITH ResourceCounts AS (
    SELECT c.CourseID,
           c.Title,
           COUNT(r.ResourceID) AS ResourceCount
    FROM Course c
    LEFT JOIN Resource r ON c.CourseID = r.CourseID
    GROUP BY c.CourseID, c.Title
)
SELECT Title, ResourceCount
FROM ResourceCounts
WHERE ResourceCount < (SELECT AVG(ResourceCount) FROM ResourceCounts)
ORDER BY ResourceCount DESC;
