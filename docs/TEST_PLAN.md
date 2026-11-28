# Manual Test Plan — Online School Sports Day System

Run these tests against the `sports_day_system` database. 

| # | Test | Expected result | Status|
|---:|---|---|---|
| 1 | Open the application while logged out | Login page appears; protected pages redirect to login | passed |
| 2 | Register a student with valid username, email and matching password (8+ chars) | Account is created with `student` role and hashed password | passed |
| 3 | Register with an already-used username or email | Friendly duplicate-account error; no second account | passed |
| 4 | Register with invalid email or mismatched passwords | Validation error; account is not created | passed |
| 5 | Log in as a student with correct credentials | Student dashboard appears | passed |
| 6 | Log in with an incorrect password | Login is rejected | passed |
| 7 | Student attempts to open an administrator POST route | HTTP 403 / unauthorized response | passed |
| 8 | Student browses schools and events | Existing school and event records are displayed | passed |
| 9 | Student submits a race application with event, class and category | Pending registration is saved with student's username as student_name | passed |
| 10 | Student opens My applications | Only registrations with that username are displayed | passed |
| 11 | Administrator logs in | Administrator dashboard and management actions appear | passed |
| 12 | Administrator creates, edits and deletes a school with no dependent events | CRUD operation succeeds | passed |
| 13 | Administrator attempts to delete a school that has events | Delete is blocked by the foreign key and a message appears | passed |
| 14 | Administrator creates, edits and deletes an event with no registrations | CRUD operation succeeds | passed |
| 15 | Administrator approves or rejects a registration | Status is updated | passed|
| 16 | Submit a form without a valid CSRF token | Request is rejected | passed |
| 17 | Search events using the search field / Fetch JSON endpoint | Matching event results are returned without PDO parameter errors | passed |
| 18 | Log out and revisit dashboard | Session ends and login is required | passed |

