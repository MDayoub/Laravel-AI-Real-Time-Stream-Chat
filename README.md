# 🚀 Laravel AI Real-Time Stream Chat

A cutting-edge AI Chat application built with **Laravel 11**, featuring real-time token streaming. This project demonstrates how to integrate local Large Language Models (LLMs) with a modern reactive frontend.



## 🌟 Overview
Unlike traditional chat apps that wait for the full response, this project uses **Token Streaming**. As the AI generates text, tokens are broadcasted instantly to the UI via WebSockets, providing a smooth, "ChatGPT-like" experience.

## 🛠 Tech Stack
- **Framework:** Laravel 11
- **AI Engine:** [Ollama](https://ollama.com/) (Local LLM)
- **Real-time Server:** Laravel Reverb (WebSockets)
- **Frontend:** Livewire 3 & Alpine.js
- **Styling:** Tailwind CSS
- **Communication:** Laravel Echo & Axios

## ⚡ Key Technical Features
- **Local AI Integration:** Direct communication with Ollama API.
- **Async Streaming:** Uses PHP generators to stream AI output without memory overhead.
- **WebSocket Broadcasting:** Real-time event dispatching using Laravel Reverb.
- **Hybrid Frontend:** Alpine.js handles the high-frequency UI updates (tokens), while Livewire manages the persistent state (database).
- **Session Decoupling:** Implements `session_write_close()` to allow concurrent WebSocket streams during long-running AI requests.

## ⚙️ Installation

### 1. Requirements
- PHP 8.2+
- Node.js & NPM
- Ollama installed (with `gemma` or `llama3` model)

### 2. Setup Project
```bash


# Install PHP dependencies
composer install

# Install JS dependencies
npm install && npm run dev

#Running the App

# Terminal 1: Reverb Server
php artisan reverb:start --debug

# Terminal 2: Vite Dev Server
npm run dev

# Terminal 3: Local Server
php artisan serve

#Terminal 4: run OLLAMA
ollama run gemma3
