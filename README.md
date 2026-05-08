# 🧠 QuizMaster Pro - Setup Guide

## Project Files

```
quiz_project/
├── index.php        → Easy Level (10 MCQs, 5 min timer)
├── medium.php       → Medium Level (10 MCQs, 4 min timer)
├── hard.php         → Hard Level (10 MCQs, 3 min timer)
├── result.php       → Final Result Page
├── admin.php        → Admin Panel
├── quiz.js          → Main JavaScript Engine
├── style.css        → Complete Stylesheet
└── results.json     → Auto-created when quiz played
```

## Setup Instructions (XAMPP / WAMP)

1. **XAMPP ya WAMP install karein** (agar nahi hai)
2. `quiz_project` folder ko `htdocs` (XAMPP) ya `www` (WAMP) mein rakhein
3. XAMPP/WAMP start karein (Apache module)
4. Browser mein jaaein: `http://localhost/quiz_project/`

## Admin Panel
- URL: `http://localhost/quiz_project/admin.php`
- Username: `admin`
- Password: `quiz@2024`

## Features
✅ 3 Level Quiz (Easy, Medium, Hard)
✅ Har level par alag timer
✅ Real-time progress bar
✅ Instant feedback (sahi/galat)
✅ Skip button
✅ Question navigation dots
✅ Final result with grade
✅ Admin Panel with stats
✅ Results save in JSON file

## Timer Settings
- Easy: 5 minutes (300 seconds)
- Medium: 4 minutes (240 seconds)  
- Hard: 3 minutes (180 seconds)
