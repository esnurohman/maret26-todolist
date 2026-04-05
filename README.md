# 🚀 TodoList App (Laravel + Livewire)

A modern and interactive Todo List application built with **Laravel**, **Livewire**, and **Tailwind CSS**.
Designed to help users manage daily tasks efficiently with real-time updates and a clean UI.

---

## ✨ Features

### 📝 Task Management

- Create, update, and delete todos
- Mark tasks as completed (real-time toggle)
- Set **priority levels** (Low, Medium, High)
- Add optional **due dates**

### 📊 Smart Dashboard

- **Daily Summary**
    - Tasks created today
    - Tasks completed today
    - Daily progress bar with dynamic color

- **Overall Summary**
    - Total tasks
    - Completed vs Pending
    - Progress indicator

### ⏰ Upcoming Tasks

- Highlight upcoming deadlines
- Visual indicators:
    - 🔴 Overdue
    - 🟡 Today
    - 🟢 Upcoming

### ⚡ Real-time Experience

- Powered by **Livewire**
- No page reloads
- Loading states for better UX

### 🎨 UI/UX

- Built with **Tailwind CSS**
- Responsive design
- Clean dashboard layout
- Interactive accordion form

---

## 🛠️ Tech Stack

- **Backend**: Laravel
- **Frontend**: Livewire + Blade
- **Styling**: Tailwind CSS
- **Database**: MySQL
- **Date Handling**: Carbon

---

## 📂 Project Structure

```bash
app/
 └── Livewire/
     └── Todos/
         ├── Index.php
         ├── Show.php

resources/views/livewire/todos/
 ├── index.blade.php
 ├── show.blade.php
 ├── edit.blade.php
 ├── create.blade.php
```

---

## ⚙️ Installation

### 1. Clone Repository

```bash
https://github.com/esnurohman/maret26-todolist.git
cd maret26-todolist
```

### 2. Install Dependencies

```bash
composer install
npm install && npm run build
```

### 3. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Setup Database

Edit `.env` and configure your database, then run:

```bash
php artisan migrate
```

### 5. Run Application

```bash
php artisan serve
```

---

## 🔥 Key Learnings

This project demonstrates:

- Proper use of **Eloquent Query vs Collection**
- Building reactive UI with **Livewire**
- Handling **date-based logic (daily stats)**
- Creating **clean dashboard UX**
- Managing **state & loading feedback**

---

## 📸 Preview

### 🖥️ Dashboard

<p align="center">
  <img src="/public/mockup/desktop.png" width="700" />
</p>

### 📱 Mobile View

<p align="center">
  <img src="/public/mockup/mobile.png" width="240" />
</p>

- Task table with toggle checkbox
- Daily progress bar
- Summary cards
- Upcoming task list

---

## 🤝 Contributing

Contributions are welcome!

```bash
fork → create branch → commit → pull request
```

---

## 📄 License

This project is open-source and available under the **MIT License**.

---

## 👨‍💻 Author

Built with ❤️ by **Eep Syaiful Nurohman**

---

## ⭐ Support

If you like this project:

👉 Give it a **star** on GitHub
👉 Share it with others

---

> “Small progress each day leads to big results.” 🚀
