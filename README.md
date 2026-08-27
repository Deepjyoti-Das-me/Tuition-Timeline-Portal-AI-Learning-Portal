<div align="center">

![BKP Sir Tuition Portal Banner](assets/images/banner.svg)

# 🎓 BKP Sir Tuition Timeline & AI Learning Portal

**A next-generation, glassmorphic lecture tracking timeline and AI-powered tuition assistant platform.**

[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Google Gemini](https://img.shields.io/badge/Google_Gemini-AI_Assistant-4285F4?style=for-the-badge&logo=google&logoColor=white)](https://ai.google.dev/)
[![Chart.js](https://img.shields.io/badge/Chart.js-Interactive_Analytics-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white)](https://www.chartjs.org/)
[![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)](https://developer.mozilla.org/en-US/docs/Web/JavaScript)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)](LICENSE)

</div>

---

## 🌟 Overview

**BKP Sir Tuition Portal** is a full-stack educational web application designed for tutors, academic centers, and computer science students. It bridges the gap between daily classroom lectures and student learning by providing an interactive timeline of syllabus coverage, downloadable notes/code, student attendance and achievement profiles, progress analytics, and a **Retrieval-Augmented (RAG) Gemini AI Assistant** trained on the course curriculum.

---

## 🏗️ System Architecture

![System Architecture](assets/images/architecture.svg)

---

## ✨ Key Features

### 📅 1. Interactive Class Timeline & Syllabus Tracker
- **Chronological Lecture Feed**: View theory and practical sessions organized by date and subject.
- **Resource Hub**: Direct links to lecture slides, Google Drive notes, and practical source code repositories.
- **Real-Time Filtering & Search**: Instant client-side search by topic, keywords, or date with category tags.
- **Session Types**: Clear categorization for *Theory Classes*, *Lab Practicals*, *Doubt Clearing*, and *Revision Batches*.

### 🤖 2. Gemini AI Tuition Assistant (RAG Engine)
- **Classroom Context Awareness**: The AI automatically reads recent timeline lectures and keywords to answer student questions about syllabus coverage, recent topics, and pending tests.
- **Custom Admin Knowledge Base**: Train the AI with custom FAQs, institute policies, syllabus outlines, and batch schedules.
- **Feedback & Self-Correction**: Students can upvote/downvote AI responses; instructors can review and refine bot answers in the AI Training Center.
- **Context-Preserving Multi-Turn Chat**: Retains conversation history with smooth animated typing indicators.

### 👨‍🏫 3. Faculty & Student Showcase
- **Teacher Profiles**: Highlight instructor bios, specializations (e.g. 8085 Microprocessor, DBMS, C/DSA), contact details, and achievements.
- **Student Hall of Fame**: Showcase student achievements, test toppers, attendance percentage gauges, custom avatar emojis, and badges.

### 📊 4. Real-time Subject Analytics
- **Dynamic Doughnut Breakdown**: Powered by [Chart.js](https://www.chartjs.org/) to visualize session distribution across subjects (e.g. Microprocessors, Algorithms, DBMS, TOC).
- **Interactive Metrics**: Live lecture counters and subject-wise completion statistics.

### 🔐 5. Comprehensive Admin Control Panel
- **Session Management**: Add, edit, or delete timeline entries with custom notes and resource links.
- **Subject Configuration**: Dynamically rename and configure subjects without altering code.
- **Profile Manager**: Create and organize teacher and student portfolio cards with emoji avatars and attendance percentages.
- **AI Training & Analytics**: Enter your Gemini API Key, add custom Q&A training pairs, and inspect student chatbot logs.

### 🎨 6. Modern Glassmorphism & Cyberpunk UI
- **Cyberpunk Dark Theme**: Built with rich CSS glassmorphism, glowing gradient accents, and responsive typography (`Outfit` / `Inter` fonts).
- **Interactive Particle Background**: Custom HTML5 canvas animation (`js/tech-bg.js`) with mouse interaction and connecting nodes.

---

## 📂 Repository Structure

```plaintext
bkpsir/
├── assets/
│   └── images/
│       ├── banner.svg              # Repository banner artwork
│       └── architecture.svg        # Architecture and data flow diagram
├── css/
│   ├── style.css                   # Main glassmorphic styles & animations
│   └── ai-bot.css                  # AI drawer & chat bubble styling
├── js/
│   └── tech-bg.js                  # Interactive cyber particle canvas
├── add_session.php                 # Admin: Add / Edit timeline session
├── admin.php                       # Admin: Management Dashboard
├── ai_handler.php                  # Backend: Gemini API RAG integration
├── ai_rating.php                   # Backend: Upvote/Downvote feedback logger
├── ai_training.php                 # Admin: AI knowledge base training center
├── config.php                      # Database connection settings
├── database.sql                    # Full MySQL database dump (1-click import)
├── index.php                       # Public: Main Timeline & Student Portal
├── init_db.php                     # Web installer & database auto-seeder
├── login.php                       # Admin authentication page
├── logout.php                      # Session destruction script
├── manage_profiles.php             # Admin: Teacher & Student profiles manager
├── modify_subjects.php             # Admin: Subject customizer
├── .gitignore                      # Git ignored files
└── README.md                       # Documentation
```

---

## 🚀 Getting Started

### Prerequisites
Make sure you have the following installed:
- **PHP** (>= 7.4 or 8.x) with `curl` and `mysqli` extensions enabled.
- **MySQL / MariaDB** (>= 5.7 or 8.0)
- **Web Server**: Apache, Nginx, or local dev tools like [XAMPP](https://www.apachefriends.org/), [WampServer](https://www.wampserver.com/), or [Laragon](https://laragon.org/).
- **Google Gemini API Key** *(Optional, for AI assistant features)*: Get a free key at [Google AI Studio](https://aistudio.google.com/).

---

### 📦 Installation Steps

#### 1. Clone the Repository
```bash
git clone https://github.com/yourusername/tuition-timeline.git
cd tuition-timeline
```

#### 2. Move to Web Server Directory
Place the repository folder into your server's root directory:
- **XAMPP (Windows)**: `C:\xampp\htdocs\bkpsir`
- **WAMP (Windows)**: `C:\wamp64\www\bkpsir`
- **Linux Apache**: `/var/www/html/bkpsir`

#### 3. Configure Database Connection
Open `config.php` and verify your database credentials:
```php
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "tuition_timeline";
```

#### 4. Initialize Database (Choose Option A or B)

- **Option A (Automated Web Installer - Recommended)**:
  Open your browser and navigate to:
  ```
  http://localhost/bkpsir/init_db.php
  ```
  This creates the database, all required tables, and seeds sample lectures, profiles, and initial AI knowledge!

- **Option B (Manual SQL Import)**:
  Open **phpMyAdmin** or your MySQL CLI and import `database.sql`:
  ```bash
  mysql -u root -p < database.sql
  ```

---

## 🔑 Default Credentials

| Role | Username | Password |
| :--- | :--- | :--- |
| **Administrator** | `admin` | `admin123` |

> 🔒 *Note: You can change the admin password at any time in `users` table or customize authentication in `login.php`.*

---

## 🤖 Configuring the Gemini AI Assistant

1. Go to [Google AI Studio](https://aistudio.google.com/) and generate an API key.
2. Log in to the Admin Dashboard (`http://localhost/bkpsir/login.php`).
3. Click on **AI Training Center** (`ai_training.php`).
4. Paste your Gemini API Key into the **Gemini API Configuration** card and click **Save Key**.
5. Your students can now ask questions to **BKP AI** directly from the live portal!

---

## 📸 Adding Your Own Screenshots to GitHub

If you want to showcase your live user interface on GitHub, place your screenshots in `assets/images/` and embed them into this README:

```markdown
### 📸 Live Application Preview
| Lecture Timeline | AI Assistant Drawer |
| :---: | :---: |
| ![Timeline Preview](assets/images/timeline-preview.png) | ![AI Bot Preview](assets/images/ai-bot-preview.png) |

| Admin Dashboard | Profiles Management |
| :---: | :---: |
| ![Admin Preview](assets/images/admin-preview.png) | ![Profiles Preview](assets/images/profiles-preview.png) |
```

---

## 🛠️ Technology Stack

- **Frontend**: Vanilla JavaScript (ES6+), HTML5 Canvas, Glassmorphic CSS3, [Chart.js](https://www.chartjs.org/), [Boxicons](https://boxicons.com/), Google Fonts (`Outfit`, `Inter`).
- **Backend**: PHP (REST APIs, Session Management, Prepared Statements).
- **Database**: MySQL / MariaDB (InnoDB, UTF-8 Unicode).
- **AI / LLM**: Google Gemini API via cURL with custom RAG context formatting.

---

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!
1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📄 License

This project is licensed under the [MIT License](LICENSE) - feel free to use and customize it for your academic institution or personal tutoring platform.

<div align="center">
  <sub>Crafted with ❤️ for students and educators.</sub>
</div>
