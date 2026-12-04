# Kennedy Adosibe Awine — Developer Portfolio (`KentechX`)

Welcome to the source repository for my personal developer portfolio, **[KentechX](https://kentechx.com/)**. I am a Computer Science student at Accra Technical University and a full-stack software developer building web platforms, Android applications, database-driven management systems, and automated workflows. I am also developing my cybersecurity and cloud engineering skills, with AI engineering as a future area of interest.

---

## Featured Projects

### 1. Trenchkid Support Foundation Platform

A full-stack nonprofit web application and content management system built to support community initiatives and online donations.

- **Key features:** Paystack card and Ghana Mobile Money integration, server-side payment verification, donor records management, gallery CMS, and multi-factor administrator authentication.
- **Tech stack:** PHP, MySQL, JavaScript, Bootstrap, Paystack API

### 2. RichCare Hospital Management System

An end-to-end clinical operations and hospital workflow platform designed to digitize healthcare administration.

- **Key features:** Patient registration, appointment scheduling, electronic medical records (EMR), laboratory results, prescriptions, billing and invoicing, audit logging, and role-based access control.
- **Tech stack:** PHP, MySQL, HTML, CSS, JavaScript, Bootstrap

### 3. BOTECH Digital Campus

A multi-role school management portal built for administrators, teachers, and students.

- **Key features:** Student enrollment, teacher marks entry, automated semester result generation, profile image uploads, password recovery, and role-based permissions.
- **Tech stack:** PHP, MySQL, JavaScript, Bootstrap

### 4. Daymark — Student Time-Management and Advisory System

A cross-platform productivity and academic planning system built for students.

- **Key features:** Schedule conflict detection, workload-risk indicators, secure user authentication, and isolated database storage.
- **Tech stack:** Java, Android SDK, SQLite, PHP, MySQL

### 5. Ken — Android Voice Assistant

A native Java-based Android voice assistant focused on hands-free device control and safety checks.

- **Key features:** Contact matching with ambiguity checks, voice-triggered calls, app launching, flashlight control, alarms, reminders, and message drafting.
- **Tech stack:** Java, Android SDK, SpeechRecognizer API

### 6. AI-Assisted Front Desk Call Management System

An automated call-logging and intake workflow built for rapid front-desk operations.

- **Key features:** Concurrency-safe reference ID generation (`CALL-YYYY-XXXX`), automated HTML email notifications, and structured activity logging.
- **Tech stack:** Google Apps Script, Google Sheets, Google Forms, Gmail API

---

## Tech Stack

- **Languages:** Java, PHP, JavaScript (ES6+), SQL, HTML5, CSS3
- **Frameworks and platforms:** Android SDK, Next.js / `vinext`, Bootstrap, Google Apps Script
- **Databases and storage:** MySQL, MariaDB, SQLite, Cloudflare D1 / Drizzle ORM
- **Networking, systems, and security:** Linux administration, Cisco Packet Tracer (VLANs, routing, NAT/PAT, DHCP/DNS), SIEM and log monitoring (Splunk, Prometheus, Grafana), Docker/Podman
- **Tools and deployment:** Git, GitHub, Android Studio, VS Code, XAMPP, Cloudflare, Netlify

---

## Project Structure

- `index.php`, `admin/`, `assets/` — PHP/MySQL portfolio website and administrator dashboard
- `app/` — Next.js / `vinext` application routes, pages, and UI
- `app/chatgpt-auth.ts` — Optional workspace authentication and Sign in with ChatGPT helpers
- `db/schema.ts` — Drizzle ORM database schema
- `examples/d1/` — Reference Cloudflare D1 integration examples
- `vite.config.ts` — Local development configuration and simulated bindings

---

## Local Development Setup

This repository includes a PHP/MySQL portfolio and a Node.js / `vinext` application.

### PHP portfolio (XAMPP)

Follow [README-PHP.md](README-PHP.md) to start the PHP site with Apache and MySQL, import `database.sql`, and create the administrator account.

### Node.js / `vinext` application

#### Prerequisites

- **Node.js** `>= 22.13.0`
- **npm**

#### Getting started

1. **Clone the repository:**

   ```bash
   git clone https://github.com/kennedyadosibe/my-portfolio.git
   cd my-portfolio
   ```

2. **Install dependencies:**

   ```bash
   npm install
   ```

3. **Create the `.openai` directory and local binding configuration** at `.openai/hosting.json`. This file is intentionally not committed; use the following defaults when you do not need D1 or R2 bindings:

   ```json
   {
     "d1": null,
     "r2": null
   }
   ```

4. **Start the development server:**

   ```bash
   npm run dev
   ```

### Useful commands

| Command | Description |
| --- | --- |
| `npm run dev` | Start the local `vinext` development server |
| `npm run build` | Build the `vinext` application |
| `npm test` | Build the application and run the Node.js test suite |
| `npm run db:generate` | Generate Drizzle migrations after updating `db/schema.ts` |

---

## Connect

- **Portfolio:** [kentechx.com](https://kentechx.com/)
- **GitHub:** [kennedyadosibe](https://github.com/kennedyadosibe)
- **LinkedIn:** [Kennedy Adosibe Awine](https://www.linkedin.com/in/kennedy-awine-adosibe-836164348/)
