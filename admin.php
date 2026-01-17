<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot Admin Panel</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background-color: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .admin-container {
            width: 800px;
            margin: 50px auto;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        
        .admin-header {
            background-color: #4a6fa5;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .admin-section {
            margin-bottom: 30px;
        }
        
        .admin-section h2 {
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
            color: #4a6fa5;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        textarea {
            height: 100px;
            resize: vertical;
        }
        
        button {
            background-color: #4a6fa5;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.2s;
        }
        
        button:hover {
            background-color: #3a5a8a;
        }
        
        .message {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        
        tr:hover {
            background-color: #f1f1f1;
        }
        
        .nav-links {
            margin-top: 20px;
            text-align: center;
        }
        
        .nav-links a {
            color: #4a6fa5;
            text-decoration: none;
            margin: 0 10px;
        }
        
        .nav-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>Chatbot Admin Panel</h1>
        </div>
        
        <?php
        // Include the ChatbotAI class
        require_once 'ChatbotAI.php';
        
        // Create a new instance of the ChatbotAI class
        $chatbot = new ChatbotAI();
        
        // Check if form was submitted
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Get form data
            $question = trim($_POST['question']);
            $answer = trim($_POST['answer']);
            
            // Validate form data
            if (empty($question) || empty($answer)) {
                echo '<div class="message error">Please fill in both fields.</div>';
            } else {
                // Add the new response to the chatbot
                $chatbot->learnResponse($question, $answer);
                echo '<div class="message success">New response added successfully!</div>';
            }
        }
        
        // Get learning data to display
        $learningFile = __DIR__ . '/chatbot_learning.json';
        $learningData = [];
        
        if (file_exists($learningFile)) {
            $data = file_get_contents($learningFile);
            $learningData = json_decode($data, true);
            if (!is_array($learningData)) {
                $learningData = [];
            }
        }
        ?>
        
        <div class="admin-section">
            <h2>Teach the Chatbot</h2>
            <p>Add new questions and responses for the chatbot to learn.</p>
            
            <form method="post" action="">
                <div class="form-group">
                    <label for="question">Question:</label>
                    <input type="text" id="question" name="question" placeholder="Enter a question..." required>
                </div>
                
                <div class="form-group">
                    <label for="answer">Answer:</label>
                    <textarea id="answer" name="answer" placeholder="Enter the response..." required></textarea>
                </div>
                
                <button type="submit">Add Response</button>
            </form>
        </div>
        
        <div class="admin-section">
            <h2>Learned Responses</h2>
            <?php if (empty($learningData)): ?>
                <p>No learned responses yet.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Question</th>
                            <th>Response</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($learningData as $question => $answer): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($question); ?></td>
                                <td><?php echo htmlspecialchars($answer); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        
        <div class="nav-links">
            <a href="index.html">Back to Chatbot</a>
        </div>
    </div>
</body>
</html>