# Hospital Management System (HMS) - FCIT Professional Edition 🏥

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-00000F?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)
![Networking](https://img.shields.io/badge/Cisco_Packet_Tracer-Design-049FD9?style=for-the-badge&logo=cisco&logoColor=white)

An enterprise-grade, role-based management platform developed for the **Faculty of Computers and Information Technology (FCIT)** at **Innovation University**. This project serves as an integrated capstone for **Database Management Systems (CF229)** and **Computer Networks (CF223)**.

---

## 📸 System Preview

| Login Portal | Command Center Dashboard |
| :---: | :---: |
| ![Login Screen](screenshots/login.png) | ![Dashboard](screenshots/dashboard.png) |
| *Secure entry with hashed credentials* | *Real-time analytics and stat cards* |

| Staff Management | Financial Control (Billing) |
| :---: | :---: |
| ![Staff List](screenshots/staff.png) | ![Billing](screenshots/billing.png) |
| *Role-based management (RBAC)* | *Financial tracking and payment history* |

| Technical Architecture | Meet the Developers |
| :---: | :---: |
| ![Architecture](screenshots/architecture.png) | ![Team Modal](screenshots/team_modal.png) |
| *ERD and Packet Tracer integration* | *Professional credit system* |

---

## 🛠️ Technical Stack
* **Backend:** PHP 8.0+ (Secure Session Management & PDO)
* **Database:** MySQL/MariaDB via XAMPP (Relational Integrity & Foreign Keys)
* **Frontend:** Bootstrap 5, Chart.js (Analytics), Mermaid.js (Interactive ERD), FontAwesome 6
* **Infrastructure:** Cisco Packet Tracer (Client-Server Subnet Architecture)

---

## 🚀 Key Features

### 🔐 Security & Access Control
* **Expert-Level RBAC:** Distinct interfaces for Admins, Doctors, and Receptionists using the **Principle of Least Privilege**.
* **Smart Authentication:** Secure login system supporting both hashed passwords and a "Smart Bridge" for legacy mock data.
* **Session Integrity:** Automated session timeouts and protected PHP includes to prevent URL bypassing.

### 📊 "Next Level" Analytics Dashboard
* **Dynamic Visualization:** Interactive Bar charts for Department workload and Doughnut charts for Room occupancy.
* **Actionable Stat Cards:** Clickable summaries (Active Patients, Available Rooms) that navigate directly to filtered modules.
* **Activity Feed:** A real-time timeline tracking the latest admissions, staff updates, and financial transactions.

### 🏥 Clinical & Financial Workflow
* **Patient Lifecycle:** Digital registration, room assignment tracking, and appointment scheduling with interactive Modals.
* **Professional PDF Export:** One-click generation of clinical prescriptions and invoices with team credentials and university branding.
* **Medical Records:** Centralized clinical portal for doctors to record diagnoses and treatments.

### 🛡️ System Integrity & Maintenance
* **One-Click Backup:** Automated export script that generates a full `.sql` snapshot of the database structure and data.
* **Smart System Reset:** A "Danger Zone" tool that purges clinical data while maintaining structure and a default admin account.

---

## 🌐 Network Integration (CF223)
The software functions as the **Application Layer** of a simulated hospital infrastructure. 
* **Architecture:** Host-Server design simulated in **Cisco Packet Tracer**.
* **Connectivity:** The central XAMPP server node allows authorized devices in the "Doctors Wing" or "Reception Subnet" to access the database wirelessly via static IP addressing.
* **Proof of Concept:** Verified routing through ICMP (Ping) and HTTP service verification within the Packet Tracer environment.

---

## 📦 Installation (The "One-Move" Rule)
1.  **Environment:** Install **XAMPP** (Apache & MySQL).
2.  **Deployment:** Place the `hospital_system` folder in `C:\xampp\htdocs\`.
3.  **Database:** * Open `localhost/phpmyadmin`.
    * Create a database named `hospital_management_system`.
    * Import the `hms_backup.sql` file located in the root directory.
4.  **Access:** Navigate to `http://localhost/hospital_system/`.

---

## 👨‍💻 Development Team

**Faculty of Computers and Information Technology (FCIT) | Innovation University**

| Developer | ID | Email |
| :--- | :--- | :--- |
| **Ahmed Hesham Ramadan Ismail** | 24030005 | [Contact](mailto:ahmed.ramadan.24030005@iu.edu.eg) |
| **Youssef Sameh Ahmed Noby** | 24030126 | [Contact](mailto:youssef.ahmed.24030126@iu.edu.eg) |
| **Eyad Ayman Mohamed Talaat** | 24030150 | [Contact](mailto:eyad.mohamed.24030150@iu.edu.eg) |
| **Moatasem Mohamed Mostafa Saied** | 24030055 | [Contact](mailto:moatasem.mostafa.24030055@iu.edu.eg) |
| **Marwan Bahaa Mohammed Elsayed** | 24030006 | [Contact](mailto:marwan.mohammed.24030006@iu.edu.eg) |
| **Youssef Wael Atef Mohamed** | 24030217 | [Contact](mailto:youssef.atef.24030217@iu.edu.eg) |

---
*Developed for Spring 2026 Semester - Level 2*