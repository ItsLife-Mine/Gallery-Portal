The Gallery Portal is a dynamic web-based application developed to organize and display institutional event images in a structured manner. The system allows users to browse images year-wise and event-wise, while maintaining efficient backend database management for seamless image retrieval.

 Features

 Year-wise image categorization

 Event-wise image organization

 Dynamic image fetching from database

 Modal-based full image preview

 Admin-manageable structured database

 Fully responsive user interface

Tech Stack

Frontend: HTML5, CSS3, Bootstrap, JavaScript

Backend: PHP

Database: MySQL

Server: XAMPP / Apache

 System Architecture

Images are stored with references in the database.

Events are linked to respective years using relational mapping.

Dynamic queries fetch images based on selected year and event.

Backend handles data retrieval and frontend renders content dynamically.

 Database Structure (Simplified)
 years Table
Field	Type
id	INT (Primary Key)
year	INT
 events Table
Field	Type
id	INT (Primary Key)
event_name	VARCHAR
year_id	INT (Foreign Key)
 images Table
Field	Type
id	INT (Primary Key)
file_name	VARCHAR
event_id	INT (Foreign Key)
Installation & Setup

Clone the repository

git clone <repository-link>

Move project folder to htdocs (if using XAMPP).

Import the SQL database file into phpMyAdmin.

Update database credentials in config/db.php.

Start Apache and MySQL.

Open in browser:

http://localhost/project-folder-name
Key Learning Outcomes

Implemented relational database design

Developed dynamic content rendering using PHP & MySQL

Optimized database queries for faster image loading

Built structured and scalable web application architecture

 Author

Swadha Sharma
Full Stack Web Developer
