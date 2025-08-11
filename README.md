# 🖼️ AI Image Background Remover (Laravel)

> A simple Laravel-based application that uses the [Remove.bg API](https://www.remove.bg/api) to remove image backgrounds instantly using AI.

![License](https://img.shields.io/github/license/yourusername/laravel-bg-remover?color=blue)
![Laravel](https://img.shields.io/badge/Laravel-10.x-red?logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php)
![API](https://img.shields.io/badge/API-Remove.bg-green)

---

## 📌 Features

✅ Upload an image and remove its background using AI  
✅ Simple and clean UI with modern design  
✅ Supports PNG/JPG images up to **5 MB**  
✅ Instant download option after processing  
✅ Built with Laravel, HTML, and CSS  

---

## 🚀 Live Demo  
*(Add your live link here if hosted)*

---

## 📸 Screenshots

### Upload Image
![Upload Screenshot](https://via.placeholder.com/800x400?text=Upload+Screen)

### Background Removed
![Result Screenshot](https://via.placeholder.com/800x400?text=Result+Screen)

---

## 🛠️ Installation & Setup

Follow these steps to set up the project locally.

```bash
# 1️⃣ Clone the repository
git clone https://github.com/yourusername/laravel-bg-remover.git

# 2️⃣ Navigate into the project folder
cd laravel-bg-remover

# 3️⃣ Install dependencies
composer install

# 4️⃣ Create environment file
cp .env.example .env

# 5️⃣ Generate Laravel app key
php artisan key:generate

# 6️⃣ Set your Remove.bg API Key in .env
REMOVE_BG_API_KEY=your_api_key_here

# 7️⃣ Serve the application
php artisan serve
