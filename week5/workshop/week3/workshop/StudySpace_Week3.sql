CREATE TABLE Courses (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    CourseName VARCHAR(100) NOT NULL,
    Description TEXT
);

CREATE TABLE Modules (
    ModuleID INT AUTO_INCREMENT PRIMARY KEY,
    ModuleName VARCHAR(100) NOT NULL,
    CourseID INT NOT NULL,
    FOREIGN KEY (CourseID)
    REFERENCES Courses(CourseID)
);

CREATE TABLE Resources (
    ResourceID INT AUTO_INCREMENT PRIMARY KEY,
    Title VARCHAR(150) NOT NULL,
    ResourceType VARCHAR(50),
    ResourceURL VARCHAR(255),
    ModuleID INT NOT NULL,
    FOREIGN KEY (ModuleID)
    REFERENCES Modules(ModuleID)
);

INSERT INTO Courses (CourseName, Description)
VALUES
('Cyber Security', 'Introduction to cyber security'),
('Web Development', 'HTML, CSS, PHP and JavaScript'),
('Database Systems', 'Database design and SQL');

INSERT INTO Modules (ModuleName, CourseID)
VALUES
('Network Security', 1),
('Web Design', 2),
('PHP Development', 2),
('MySQL Basics', 3);

INSERT INTO Resources
(Title, ResourceType, ResourceURL, ModuleID)
VALUES
('Network Security Notes', 'PDF', 'notes/network.pdf', 1),
('HTML Tutorial', 'Video', 'videos/html.mp4', 2),
('CSS Guide', 'PDF', 'notes/css.pdf', 2),
('PHP Introduction', 'Video', 'videos/php.mp4', 3),
('SQL Tutorial', 'PDF', 'notes/sql.pdf', 4);

INSERT INTO Courses (CourseName, Description)
VALUES
('Programming Fundamentals', 'Basic programming concepts');


SELECT * FROM Courses;


SELECT * FROM Modules;


SELECT * FROM Resources;


SELECT
    Courses.CourseName,
    Modules.ModuleName,
    Resources.Title,
    Resources.ResourceType
FROM Courses
INNER JOIN Modules
ON Courses.CourseID = Modules.CourseID
INNER JOIN Resources
ON Modules.ModuleID = Resources.ModuleID;


-- ============================================
-- 5. LEFT JOIN
-- ============================================

SELECT
    Courses.CourseName,
    Modules.ModuleName,
    Resources.Title
FROM Courses
LEFT JOIN Modules
ON Courses.CourseID = Modules.CourseID
LEFT JOIN Resources
ON Modules.ModuleID = Resources.ModuleID;

CREATE VIEW StudySpaceResources AS
SELECT
    Courses.CourseName,
    Modules.ModuleName,
    Resources.Title,
    Resources.ResourceType
FROM Courses
INNER JOIN Modules
ON Courses.CourseID = Modules.CourseID
INNER JOIN Resources
ON Modules.ModuleID = Resources.ModuleID;

SELECT * FROM StudySpaceResources;


SELECT
    Courses.CourseName,
    COUNT(Resources.ResourceID) AS TotalResources
FROM Courses
LEFT JOIN Modules
ON Courses.CourseID = Modules.CourseID
LEFT JOIN Resources
ON Modules.ModuleID = Resources.ModuleID
GROUP BY Courses.CourseID, Courses.CourseName;


WITH ResourceCounts AS (
    SELECT
        Modules.CourseID,
        COUNT(Resources.ResourceID) AS TotalResources
    FROM Modules
    LEFT JOIN Resources
    ON Modules.ModuleID = Resources.ModuleID
    GROUP BY Modules.CourseID
)
SELECT
    Courses.CourseName,
    COALESCE(ResourceCounts.TotalResources, 0)
    AS TotalResources
FROM Courses
LEFT JOIN ResourceCounts
ON Courses.CourseID = ResourceCounts.CourseID;