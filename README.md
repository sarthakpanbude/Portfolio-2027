# Sarthak Milind Panbude — Premium 3D Personal Portfolio 2027

A futuristic, interactive 3D personal portfolio built with **PHP 8+, HTML5, CSS3, Vanilla JavaScript, and Three.js** — zero Node.js, zero npm, zero build tools. Runs directly on **XAMPP Apache**.

## How to Run Locally on XAMPP

1. Open **XAMPP Control Panel**.
2. Click **Start** next to **Apache** (MySQL is optional until you enable database mode).
3. Open your browser and visit:
   - If folder is named `Portfolio 2027`: `http://localhost/Portfolio%202027/`
   - If renamed to `Portfolio_2027`: `http://localhost/Portfolio_2027/`

## Folder Structure

```text
Portfolio 2027/
├── index.php             # Cinematic 3D homepage
├── about.php             # About, education, experience, skills & certifications
├── projects.php          # Filterable project gallery
├── project-detail.php    # Detailed project view
├── contact.php           # Secure PHP contact form (CSRF + honeypot + rate limit)
├── resume.php            # Print-ready digital resume (Save as PDF)
├── .htaccess             # Apache security headers & optional clean URLs
├── assets/
│   ├── css/style.css     # Complete futuristic glassmorphism design system
│   ├── js/main.js        # Mobile menu, scroll reveal, category filters
│   ├── js/three-scene.js # Interactive 3D Three.js hero scene with fallback
│   └── images/           # Profile photo & SVG favicon
├── includes/
│   ├── header.php        # Shared SEO header & navigation
│   ├── footer.php        # Shared footer & scripts
│   └── functions.php     # Helpers, data loader, contact processor & icons
├── config/
│   └── database.php      # Ready-to-enable MySQL PDO connector
├── data/
│   ├── portfolio_data.php # Personal info, education, skills, experience, certs
│   └── projects.json     # Decoupled project list (edit without touching UI)
├── sql/
│   └── schema.sql        # Complete MySQL schema & seed data
├── storage/
│   └── .htaccess         # Protects saved contact messages from web access
└── admin/
    ├── index.php         # Future admin architecture status page
    └── README.md         # Roadmap for dynamic admin dashboard
```

## How to Edit Your Content (No Design Changes Needed)

- **Personal details, Education, Skills, Experience, Certifications, Services:** Edit `data/portfolio_data.php`.
- **Add / Edit / Delete Projects:** Edit `data/projects.json`.
- **Add a project image:** Place the image in `assets/images/` and set `"image": "assets/images/your-file.jpg"` inside `data/projects.json`.
- **Editable Experience entries:** Look for `TechnoHacks – AI Developer & Automation Internship` and `OxyBrain – Web Development Internship` in `data/portfolio_data.php` to fill in your exact dates and responsibilities.

## Optional: Switch to MySQL Database Mode

1. Start **MySQL** in XAMPP.
2. Open `http://localhost/phpmyadmin`.
3. Import `sql/schema.sql`.
4. Open `config/database.php` and change:
   ```php
   define('USE_DATABASE', true);
   ```
The portfolio will automatically read projects from MySQL and store contact messages in the `contact_messages` table (with JSON fallback if MySQL is ever offline).
