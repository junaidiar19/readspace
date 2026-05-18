# Product Requirements Document (PRD)

## Product Name

### readspace.id
Working tagline:

> **“A calm documentation-style learning platform.”**

---

# 1. Product Vision

Membangun platform belajar modern dengan pengalaman seperti membaca technical documentation:

* clean,
* fast,
* calm,
* focused.

Platform memungkinkan user:

* menyusun pengetahuan secara terstruktur,
* membaca materi dengan nyaman,
* mengelola course pribadi/public,
* dan terus memperbarui knowledge secara berkelanjutan.

Berbeda dengan platform online course tradisional yang video-heavy, platform ini berfokus pada:

> structured reading experience.

---

# 2. Background Problem

Saat ini pembelajaran online memiliki beberapa masalah:

## Existing Problems

* Materi terlalu video-centric
* Sulit melakukan revisit knowledge
* Navigasi pembelajaran tidak nyaman
* Informasi tercecer di chat AI
* Tidak ada struktur knowledge yang jelas
* Learning experience terlalu ramai/distraction-heavy

Sedangkan technical documentation seperti:

* [Tailwind CSS Docs](https://tailwindcss.com/docs?utm_source=chatgpt.com)
* [Nuxt Docs](https://nuxt.com/docs?utm_source=chatgpt.com)
* [Laravel Docs](https://laravel.com/docs?utm_source=chatgpt.com)

memiliki pengalaman belajar yang:

* lebih fokus,
* mudah dicari,
* nyaman dibaca ulang,
* dan scalable.

---

# 3. Product Positioning

## Not:

* LMS tradisional
* Platform video course
* Note-taking app
* Docs generator

## But:

> Documentation-style learning platform

---

# 4. Target Users

## Primary Users

* Developers
* Self-learners
* Knowledge workers
* Technical creators
* Professionals yang suka belajar melalui reading

## Secondary Users

* Educators
* Trainers
* Internal company learning teams

---

# 5. Core Product Principles

## 1. Calm

UI tidak ramai dan minim distraksi.

## 2. Fast

Navigasi dan loading sangat cepat.

## 3. Focused

Membantu user fokus membaca dan memahami materi.

## 4. Structured

Knowledge tersusun rapi dan mudah diakses ulang.

## 5. Readability First

Pengalaman membaca lebih penting daripada banyak fitur.

---

# 6. User Roles

## Single Role

### User

User dapat:

* register/login,
* membuat folder,
* membuat course,
* membaca course,
* membeli course,
* membuat notes,
* membuat highlights.

Authentication:

* Email/password
* Google Login

---

# 7. Product Scope (MVP)

# 7.1 Folder Management

User dapat membuat folder/topik.

Contoh:

* Technology
* Business
* AI
* Politics

### Features

* Create folder
* Edit folder
* Delete folder
* Reorder folder

---

# 7.2 Course Management

Course berada di dalam folder.

### Course Properties

* Title
* Description
* Thumbnail
* Visibility

  * Public
  * Private
* Pricing

  * Free
  * Paid

### Features

* Create course
* Edit course
* Publish/unpublish
* Course landing page
* Course enrollment

---

# 7.3 Chapter Management

Course dapat memiliki chapter.

### Features

* Create chapter
* Reorder chapter
* Edit chapter

---

# 7.4 Lesson Management

Lesson adalah unit utama pembelajaran.

### Lesson Content

* Text
* Image
* Code block
* Embedded video (optional)

### Features

* Markdown-based editor
* Draft mode
* Publish lesson
* Edit lesson
* Reorder lesson
* Estimated reading time

---

# 7.5 Lesson Version History

Setiap perubahan lesson disimpan.

### Features

* Auto save version
* View previous versions
* Restore previous version

---

# 7.6 Reader Experience

## Layout

```txt id="z0llrm"
---------------------------------------------------------
| Sidebar | Main Content              | Table of Content |
---------------------------------------------------------
```

---

## Left Sidebar

Menampilkan:

* chapter,
* lesson list,
* progress.

### Features

* Collapsible
* Sticky
* Remember last scroll position

---

## Main Content

Fokus pada readability.

### Features

* Responsive typography
* Syntax highlighting
* Optimized spacing
* Dark mode

---

## Right Sidebar (TOC)

Auto-generated dari heading markdown.

### Features

* Sticky
* Active heading indicator
* Smooth scrolling

---

# 7.7 Public Course

Course public dapat diakses user lain.

### Features

* SEO-friendly URL
* Public landing page
* Course detail page

Example:

```txt id="qu4j77"
domain.com/@junaidi/laravel-backend
```

---

# 7.8 Enrollment System

Untuk course free:

* user dapat “Get Course”

Untuk course paid:

* user dapat membeli course.

### Features

* Access purchased/free course
* Receive latest updates automatically

---

# 7.9 Notes & Highlights

## Highlights

User dapat highlight text di lesson.

### Features

* Highlight selected text
* Save highlight
* Highlight colors

---

## Notes

User dapat membuat catatan pribadi.

### Features

* Personal notes
* Linked to lesson
* Private only

---

# 7.10 Continue Reading

Platform menyimpan progress terakhir user.

### Features

* Continue reading section
* Last opened lesson

---

# 8. Excluded Features (Not in MVP)

## Excluded

* AI assistant
* Quiz
* Discussion forum
* Social feed
* Gamification
* Certificate
* Live class
* Collaborative editing
* Creator subscription
* Marketplace
* Course cloning

---

# 9. Tech Stack

## Backend

* [Laravel](https://laravel.com?utm_source=chatgpt.com)

## Frontend

* [Livewire](https://livewire.laravel.com?utm_source=chatgpt.com)
* SPA Mode

## Styling

* [Tailwind CSS](https://tailwindcss.com?utm_source=chatgpt.com)

## Database

* [MySQL](https://www.mysql.com?utm_source=chatgpt.com)

## Authentication

* Laravel Socialite (Google Login)

---

# 10. Suggested Database Structure

## Main Entities

```txt id="1lf9j3"
users
folders
courses
chapters
lessons
lesson_versions
enrollments
notes
highlights
```

---

# 11. UX Direction

## Design Characteristics

* Minimal
* Clean
* Spacious
* Typography-focused
* Documentation-inspired

## Inspirations

* [Tailwind CSS Docs](https://tailwindcss.com/docs?utm_source=chatgpt.com)
* [GitBook](https://www.gitbook.com?utm_source=chatgpt.com)
* [Linear](https://linear.app?utm_source=chatgpt.com)
* [ReadMe](https://readme.com?utm_source=chatgpt.com)

---

# 12. SEO Strategy

Public course & lesson dapat diindex Google.

### Goals

* Organic traffic
* Searchable knowledge
* Evergreen learning content

---

# 13. Future Opportunities (Post MVP)

## Possible Future Features

* AI summarize
* AI lesson generation
* Semantic search
* Quiz
* Flashcards
* Team workspace
* Course analytics
* Interactive playground
* Mobile app

---

# 14. Success Metrics

## MVP Metrics

* Daily reading sessions
* Average reading duration
* Course completion rate
* Returning users
* Notes/highlights usage
* Public course views

---

# 15. MVP Priority

## Phase 1

* Auth
* Folder
* Course
* Chapter
* Lesson
* Reader layout
* Markdown rendering

## Phase 2

* Public course
* Enrollment
* Paid course
* Notes
* Highlights

## Phase 3

* Version history
* Continue reading
* SEO optimization
* UX polishing

---

# 16. Final Product Statement

> A calm documentation-style learning platform
> built for structured, focused, and comfortable learning.
