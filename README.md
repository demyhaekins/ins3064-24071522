# INS3064 PHP Projects

Small PHP projects built for INS3064.

## Portfolio

`portfolio.php` presents personal information, education, skills, interests,
and a dynamically generated last-updated timestamp.

## Student Grade Calculator

`gradecalculator.php` accepts student names and four assessment scores. It
validates scores from 0 to 100, calculates averages and letter grades, and
ranks students from highest average to lowest.

## Homework 4: University Course Registration Database

`university_db.sql` creates the complete `university_db` MySQL database. It
includes departments, instructors, students, courses, semesters, and enrollments,
with foreign keys, unique constraints, checks, defaults, and realistic sample data.

- Entry page: `homework4.php`
- SQL deliverable: `university_db.sql`
- Run locally: `http://localhost/php-portfolio/homework4.php`

## Homework 3: Registration and Survey

The multi-page form flow consists of:

- `homework3.php` - entry point
- `register.php` - registration with server-side validation
- `survey.php` - survey with session protection
- `summary.php` - collected-data summary and start-over flow
- `styles.css` - shared responsive styling

The session is maintained across all three steps and is cleared by the
Start Over button.

## Run locally with XAMPP

1. Put the `php-portfolio` folder inside XAMPP's `htdocs` directory.
2. Start Apache from the XAMPP Control Panel.
3. Open the applications:
   - `http://localhost/php-portfolio/portfolio.php`
   - `http://localhost/php-portfolio/gradecalculator.php`
   - `http://localhost/php-portfolio/homework3.php`