Student Grievance Portal (No Authentication)

This project is a simple web-based grievance management system built using PHP and MySQL. It allows students to submit complaints and track their status using a unique tracking ID, without requiring login or registration.

---

Features

- Submit grievances without creating an account
- Automatic generation of a unique tracking ID for each complaint
- Track complaint status using the tracking ID
- Admin panel for viewing and managing grievances
- Status updates (Pending, In Progress, Resolved)
- Optional file upload support
- Clean and straightforward interface

---

Tech Stack

- Backend: PHP (Core PHP)
- Database: MySQL
- Frontend: HTML, CSS, JavaScript
- Server: Apache

---

System Overview

Student

- Submits a grievance with required details
- Receives a unique tracking ID
- Uses the tracking ID to check status and responses

Admin

- Views all submitted grievances
- Updates complaint status
- Adds responses to grievances
- Monitors overall activity

---

Database Schema

Grievances Table

Field| Type
id| INT (PK)
tracking_id| VARCHAR
name| VARCHAR
email| VARCHAR
category| VARCHAR
description| TEXT
file| VARCHAR
status| VARCHAR
admin_response| TEXT
created_at| TIMESTAMP

---

Security Considerations

- Validate all inputs to prevent SQL injection and XSS
- Use prepared statements for database queries
- Restrict file uploads by type and size
- Ensure tracking IDs are unique and difficult to guess

---

Limitations

- No authentication system
- No ownership verification of grievances
- No notification system

---

Future Enhancements

- Add user authentication
- Introduce email or SMS notifications
- Implement OTP-based tracking
- Add department-wise grievance routing
- Provide analytics and reporting features

---

License

This project is intended for academic and educational use.
