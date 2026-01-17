# AI Chatbot

A simple AI chatbot application built with PHP, JavaScript, HTML, and CSS. This chatbot can respond to user messages, learn new responses, and provide a conversational experience.

## Features

- Clean and responsive chat interface
- Real-time chat interaction
- Basic AI response functionality
- Intent detection for better understanding user messages
- Admin panel for teaching the chatbot new responses
- Learning capability to improve over time

## Requirements

- PHP 7.0 or higher
- Web server (Apache, Nginx, etc.)
- XAMPP or similar local development environment

## Installation

1. Clone or download this repository to your web server's document root (e.g., `htdocs` folder for XAMPP)
2. Make sure the directory has appropriate permissions for PHP to create and modify files
3. Access the application through your web browser (e.g., `http://localhost/ai-chatboat1/`)

## Usage

### User Interface

- Open `index.html` in your web browser to interact with the chatbot
- Type your message in the input field and press Enter or click the send button
- The chatbot will respond based on its knowledge base

### Admin Panel

- Access the admin panel by opening `admin.php` in your web browser
- Use the form to teach the chatbot new responses by adding question-answer pairs
- View all learned responses in the table below the form

## How It Works

1. The user interface is built with HTML, CSS, and JavaScript
2. When a user sends a message, JavaScript sends an AJAX request to the PHP backend
3. The PHP backend processes the message using the ChatbotAI class
4. The ChatbotAI class analyzes the message, determines the intent, and generates a response
5. The response is sent back to the frontend and displayed in the chat interface

## Files and Structure

- `index.html`: Main chat interface
- `css/style.css`: Styling for the chat interface
- `js/script.js`: JavaScript for handling user interactions
- `process.php`: PHP backend for processing chat requests
- `ChatbotAI.php`: PHP class for AI response functionality
- `admin.php`: Admin panel for teaching the chatbot
- `chatbot_learning.json`: JSON file for storing learned responses (created automatically)

## Customization

You can customize the chatbot by:

1. Modifying the CSS to change the appearance
2. Adding more predefined responses in the ChatbotAI class
3. Enhancing the AI functionality with more advanced algorithms
4. Integrating with external APIs for more capabilities

## License

This project is open-source and available for personal and commercial use.