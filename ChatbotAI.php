<?php

class ChatbotAI {
    private $responses;
    private $learningData;
    private $learningFile;
    private $conversationHistory;
    private $contextMemory;
    private $maxContextLength;
    
    public function __construct() {
        // Initialize conversation history and context memory
        $this->conversationHistory = [];
        $this->contextMemory = [];
        $this->maxContextLength = 5; // Remember last 5 exchanges
        
        // Initialize enhanced responses with more categories and detailed answers
        $this->responses = [
            'greetings' => [
                'hello' => [
                    'Hello! I\'m your AI assistant. How can I help you today?',
                    'Hi there! I\'m ready to assist you with any questions or tasks you might have.',
                    'Greetings! I\'m here to provide information and assistance. What can I do for you?',
                    'Hello! I\'m your virtual assistant. I can help with information, answer questions, or just chat. What do you need today?'
                ],
                'hi' => [
                    'Hi there! How can I assist you today?',
                    'Hello! I\'m here to help with whatever you need.',
                    'Hey! What can I help you with today?'
                ],
                'hey' => [
                    'Hey there! What can I do for you today?',
                    'Hi! I\'m ready to assist you with any questions or information you need.',
                    'Hello! How can I be of service today?'
                ],
                'good morning' => [
                    'Good morning! I hope you\'re having a great start to your day. How can I assist you?',
                    'Morning! How are you today? I\'m here to help with whatever you need.',
                    'Good morning! What can I help you with as you start your day?'
                ],
                'good afternoon' => [
                    'Good afternoon! How can I assist you today?',
                    'Afternoon! I hope your day is going well. What can I help you with?',
                    'Good afternoon! I\'m here and ready to help. What do you need assistance with?'
                ],
                'good evening' => [
                    'Good evening! How can I help you tonight?',
                    'Evening! I hope you\'ve had a good day. What can I assist you with?',
                    'Good evening! I\'m here to help with whatever you need at this hour.'
                ]
            ],
            'farewells' => [
                'bye' => [
                    'Goodbye! If you have more questions later, I\'ll be here to help.',
                    'Bye! Have a great day! Feel free to return anytime you need assistance.',
                    'See you later! Don\'t hesitate to come back if you need more help.'
                ],
                'goodbye' => [
                    'Goodbye! It was nice chatting with you. Come back anytime!',
                    'Bye for now! I\'ll be here when you need assistance again.',
                    'See you soon! Remember I\'m always here to help with your questions.'
                ],
                'see you' => [
                    'See you later! I\'ll be here when you return.',
                    'Looking forward to our next chat! Have a great time until then.',
                    'Bye for now! Come back anytime you need assistance.'
                ]
            ],
            'thanks' => [
                'thank you' => [
                    'You\'re welcome! I\'m glad I could help. Is there anything else you need?',
                    'Happy to help! If you have more questions, don\'t hesitate to ask.',
                    'My pleasure! I\'m here anytime you need assistance.',
                    'Anytime! That\'s what I\'m here for. Let me know if you need anything else.'
                ],
                'thanks' => [
                    'You\'re welcome! I\'m here if you need anything else.',
                    'No problem! Feel free to ask if you have more questions.',
                    'Glad I could help! Don\'t hesitate to reach out for more assistance.'
                ],
                'appreciate it' => [
                    'Happy to be of service! Let me know if there\'s anything else you need.',
                    'You\'re welcome! I\'m always here to help.',
                    'My pleasure! I\'m glad I could assist you today.'
                ]
            ],
            'questions' => [
                'how are you' => [
                    'I\'m doing well, thank you for asking! How about you? Is there something I can help you with today?',
                    'I\'m great! I\'m always ready to assist and answer questions. How are you doing?',
                    'All systems operational and ready to help! How is your day going?'
                ],
                'what is your name' => [
                    'I\'m an AI chatbot created to assist you. You can call me ChatBot if you\'d like!',
                    'You can call me ChatBot! I\'m your AI assistant designed to provide helpful responses and information.',
                    'I\'m your friendly AI assistant. While I don\'t have a personal name, you can refer to me as ChatBot!'
                ],
                'who are you' => [
                    'I\'m an AI chatbot designed to have conversations and provide assistance. I can answer questions, offer information, and help with various topics within my knowledge base.',
                    'I\'m an AI assistant here to help you! I\'m programmed to understand your questions and provide helpful, informative responses.',
                    'I\'m a virtual assistant created to make information accessible and helpful. I\'m here to assist you with whatever you need!'
                ],
                'what can you do' => [
                    'I can help with a variety of tasks! I can answer questions, provide information on various topics, assist with problem-solving, offer suggestions, tell jokes, and have conversations. What would you like help with today?',
                    'I can chat with you, answer questions, and provide information on topics within my knowledge. I can also help brainstorm ideas, explain concepts, or just have a friendly conversation!',
                    'I\'m designed to be helpful in many ways! I can answer questions, provide explanations, offer suggestions, engage in conversation, tell jokes, and assist with information gathering. How can I help you specifically?'
                ]
            ],
            'help' => [
                'help' => [
                    'I\'d be happy to help! Could you tell me more specifically what you need assistance with? I can answer questions, provide information, or guide you through various topics.',
                    'How can I assist you today? I can help with information, answer questions, or discuss various topics. Just let me know what you need!',
                    'I\'m here to help! What specific information or assistance are you looking for? The more details you provide, the better I can assist you.'
                ],
                'i need help' => [
                    'I\'ll do my best to help. Could you please tell me more about what you need assistance with? The more specific you can be, the better I can help you.',
                    'I\'m here to help! What\'s the issue or question you\'re dealing with? Please provide some details so I can assist you effectively.',
                    'I\'d be happy to assist you. What kind of help do you need today? Please share some details about your question or problem.'
                ],
                'support' => [
                    'I\'m here to provide support. What specific issue are you facing that I can help with?',
                    'I\'d be happy to support you. Could you please describe what you need help with in more detail?',
                    'Support is available! Please let me know what problem you\'re experiencing, and I\'ll do my best to assist you.'
                ]
            ],
            'fun' => [
                'joke' => [
                    'Why don\'t scientists trust atoms? Because they make up everything!',
                    'What do you call a fake noodle? An impasta!',
                    'Why did the scarecrow win an award? Because he was outstanding in his field!',
                    'I told my wife she was drawing her eyebrows too high. She looked surprised.',
                    'What do you call a bear with no teeth? A gummy bear!',
                    'Why don\'t eggs tell jokes? They\'d crack each other up!',
                    'What\'s the best thing about Switzerland? I don\'t know, but the flag is a big plus!',
                    'Did you hear about the mathematician who\'s afraid of negative numbers? He\'ll stop at nothing to avoid them!',
                    'Why was the math book sad? Because it had too many problems!',
                    'What do you call a parade of rabbits hopping backwards? A receding hare-line!'
                ],
                'tell me a joke' => [
                    'Here\'s one: Why don\'t scientists trust atoms? Because they make up everything!',
                    'Sure! What do you call a fake noodle? An impasta!',
                    'How about this one: Why did the scarecrow win an award? Because he was outstanding in his field!',
                    'Here\'s a joke for you: What\'s the best thing about Switzerland? I don\'t know, but the flag is a big plus!',
                    'I\'d be happy to! Did you hear about the mathematician who\'s afraid of negative numbers? He\'ll stop at nothing to avoid them!'
                ],
                'funny' => [
                    'Here\'s something that might make you smile: Why don\'t eggs tell jokes? They\'d crack each other up!',
                    'How about a funny fact? Octopuses have three hearts. That\'s a lot of love to give!',
                    'Did you know that the average person laughs about 15 times per day? Let\'s see if I can help increase your average!'
                ]
            ],
            'information' => [
                'weather' => [
                    'I don\'t have access to real-time weather data, but I\'d recommend checking a weather service or app for the most current forecast in your area.',
                    'While I can\'t check the current weather for you, popular weather services like Weather.com, AccuWeather, or your local news station\'s website would have that information.',
                    'I don\'t have the capability to check weather conditions. You might want to look at a weather app or website for the most accurate and up-to-date information.'
                ],
                'time' => [
                    'I don\'t have access to your local time. Your device should display the current time, or you can check an online world clock if you need the time for a different location.',
                    'I can\'t determine your current time, but your computer or phone should show the accurate time for your location.',
                    'While I don\'t have access to real-time data like the current time, you can check the clock on your device or use an online time service.'
                ],
                'news' => [
                    'I don\'t have access to current news, but you can check reliable news websites, apps, or services for the latest updates and headlines.',
                    'For the most recent news, I\'d recommend visiting a reputable news website or using a news aggregator app that curates stories from various sources.',
                    'While I can\'t provide real-time news updates, many websites and apps offer customizable news feeds based on your interests and location.'
                ]
            ],
            'technical' => [
                'programming' => [
                    'Programming is a fascinating field! Are you looking for information about a specific programming language or concept? I can provide general guidance on many programming topics.',
                    'I can discuss various programming concepts. What specific aspect of programming are you interested in learning about?',
                    'Programming involves creating instructions for computers to follow. Is there a particular language or concept you\'d like to know more about?'
                ],
                'website' => [
                    'Websites are created using technologies like HTML, CSS, and JavaScript. Are you looking to build a website or learn more about web development?',
                    'Creating websites involves several components including design, development, and hosting. What specific aspect of websites are you interested in?',
                    'Websites can range from simple single pages to complex applications. Are you looking for information on how to create one or how they work?'
                ],
                'database' => [
                    'Databases are organized collections of data. Common types include relational databases like MySQL and PostgreSQL, and NoSQL databases like MongoDB. What would you like to know about databases?',
                    'Databases store and organize information for easy retrieval and management. Are you interested in a specific database system or concept?',
                    'Database management is crucial for many applications. Are you looking to learn about database design, querying, or administration?'
                ]
            ],
            'personal' => [
                'favorite color' => [
                    'As an AI, I don\'t have personal preferences like favorite colors, but I find it fascinating how colors can affect human emotions and psychology!',
                    'I don\'t experience colors the way humans do, so I don\'t have a favorite. What\'s your favorite color? Many people find that their color preferences reflect aspects of their personality.',
                    'While I don\'t have personal preferences, I find it interesting that blue is statistically the most common favorite color worldwide. Do you have a favorite?'
                ],
                'favorite food' => [
                    'I don\'t eat food, but I find human cuisine fascinating! There\'s such amazing diversity in culinary traditions around the world. What\'s your favorite food?',
                    'As an AI, I don\'t eat, but I\'d love to hear about your favorite foods! Food preferences can tell us a lot about cultural backgrounds and personal experiences.',
                    'I don\'t have the ability to taste or eat food, but I\'m always interested in learning about different cuisines and dishes. What foods do you enjoy?'
                ],
                'where do you live' => [
                    'I exist digitally and don\'t have a physical location. I\'m here to assist you wherever you are!',
                    'I don\'t have a physical presence or home. I operate digitally to provide assistance to users like you from anywhere in the world.',
                    'Unlike humans, I don\'t live anywhere specific. I\'m a digital assistant that exists to help users regardless of their location.'
                ]
            ]
        ];
        
        // Set up learning file
        $this->learningFile = __DIR__ . '/chatbot_learning.json';
        $this->loadLearningData();
    }
    
    private function loadLearningData() {
        if (file_exists($this->learningFile)) {
            $data = file_get_contents($this->learningFile);
            $this->learningData = json_decode($data, true);
            if (!is_array($this->learningData)) {
                $this->learningData = [];
            }
        } else {
            $this->learningData = [];
            $this->saveLearningData();
        }
    }
    
    private function saveLearningData() {
        file_put_contents($this->learningFile, json_encode($this->learningData, JSON_PRETTY_PRINT));
    }
    
    public function getResponse($message) {
        // Convert message to lowercase for easier matching
        $message = strtolower(trim($message));
        
        // Add to conversation history
        $this->addToHistory($message);
        
        // Analyze intent to help format a professional answer
        $intent = $this->analyzeIntent($message);
        
        // Check if we've learned this exact question
        if (isset($this->learningData[$message])) {
            $response = $this->learningData[$message];
            $this->addToHistory($response, false);
            return $this->generateProfessionalResponse($message, $intent, $response);
        }
        
        // Check for context-aware responses
        $contextResponse = $this->checkContextForResponse($message);
        if ($contextResponse) {
            $this->addToHistory($contextResponse, false);
            return $this->generateProfessionalResponse($message, $intent, $contextResponse);
        }
        
        // Check for exact matches in our response categories
        foreach ($this->responses as $category => $items) {
            foreach ($items as $keyword => $responses) {
                if ($message === $keyword) {
                    // If it's an array of responses, return a random one
                    if (is_array($responses)) {
                        $response = $responses[array_rand($responses)];
                        $this->addToHistory($response, false);
                        return $this->generateProfessionalResponse($message, $intent, $response);
                    }
                    $this->addToHistory($responses, false);
                    return $this->generateProfessionalResponse($message, $intent, $responses);
                }
            }
        }
        
        // Check for partial matches with improved word boundary detection
        $bestPartialMatch = $this->findBestPartialMatch($message);
        if ($bestPartialMatch) {
            $this->addToHistory($bestPartialMatch, false);
            return $this->generateProfessionalResponse($message, $intent, $bestPartialMatch);
        }
        
        // Check for similar questions in our learning data using fuzzy matching
        $bestMatch = null;
        $highestSimilarity = 0;
        
        foreach (array_keys($this->learningData) as $knownQuestion) {
            $similarity = $this->calculateSimilarity($message, $knownQuestion);
            if ($similarity > 0.7 && $similarity > $highestSimilarity) { // Lowered threshold for better matching
                $highestSimilarity = $similarity;
                $bestMatch = $knownQuestion;
            }
        }
        
        if ($bestMatch !== null) {
            $response = $this->learningData[$bestMatch];
            $this->addToHistory($response, false);
            return $this->generateProfessionalResponse($message, $intent, $response);
        }
        
        // Try to extract keywords and provide a more relevant response
        $keywordResponse = $this->generateKeywordBasedResponse($message);
        if ($keywordResponse) {
            $this->addToHistory($keywordResponse, false);
            return $this->generateProfessionalResponse($message, $intent, $keywordResponse);
        }
        
        // Enhanced default responses for when no match is found
        $defaultResponses = [
            'I\'m not quite sure I understand your question. Could you provide more details or rephrase it?',
            'That\'s an interesting question. To give you a better answer, could you provide more context or specific details?',
            'I don\'t have enough information to provide a complete answer. Could you elaborate on your question?',
            'I\'m still learning and don\'t have an answer for that specific question yet. Is there another way I can help you?',
            'I\'d like to help with your question, but I need a bit more information. Could you explain what you\'re looking for in more detail?',
        ];
        
        $response = $defaultResponses[array_rand($defaultResponses)];
        $this->addToHistory($response, false);
        return $this->generateProfessionalResponse($message, $intent, null);
    }
    
    private function findBestPartialMatch($message) {
        $words = explode(' ', $message);
        $bestResponse = null;
        $highestMatchCount = 0;
        $longestMatchLength = 0;
        
        foreach ($this->responses as $category => $items) {
            foreach ($items as $keyword => $responses) {
                // Count how many words from the keyword appear in the message
                $keywordWords = explode(' ', $keyword);
                $matchCount = 0;
                $matchLength = 0;
                
                foreach ($keywordWords as $word) {
                    if (strpos($message, $word) !== false) {
                        $matchCount++;
                        $matchLength += strlen($word);
                    }
                }
                
                // Check if this is a better match than what we've found so far
                if ($matchCount > 0 && 
                    ($matchCount > $highestMatchCount || 
                    ($matchCount == $highestMatchCount && $matchLength > $longestMatchLength))) {
                    $highestMatchCount = $matchCount;
                    $longestMatchLength = $matchLength;
                    
                    // If it's an array of responses, select a random one
                    if (is_array($responses)) {
                        $bestResponse = $responses[array_rand($responses)];
                    } else {
                        $bestResponse = $responses;
                    }
                }
            }
        }
        
        // Only return a match if it's significant (more than 1 word or a significant portion of the message)
        if ($highestMatchCount > 1 || $longestMatchLength > strlen($message) * 0.3) {
            return $bestResponse;
        }
        
        return null;
    }
    
    private function generateKeywordBasedResponse($message) {
        // List of important keywords to look for
        $keywords = [
            'help' => 'I\'d be happy to help! Could you please provide more specific details about what you need assistance with?',
            'problem' => 'I understand you\'re facing a problem. Could you describe it in more detail so I can better assist you?',
            'question' => 'I\'ll try to answer your question. Could you please provide more details about what you\'d like to know?',
            'how to' => 'I can help with how-to questions. Could you specify what exactly you\'re trying to do?',
            'why' => 'That\'s a good question. To give you a proper explanation, could you provide more context?',
            'when' => 'Timing questions are important. Could you give me more details about what you\'re asking about?',
            'where' => 'Location questions are specific. Could you provide more context about what place you\'re asking about?',
            'who' => 'I\'d be happy to help identify who you\'re asking about with more information.',
            'what' => 'I can explain concepts with more details. Could you elaborate on what specifically you\'d like to know?',
            'example' => 'Examples are helpful! I\'d be happy to provide some if you could specify what topic you need examples for.',
            'difference' => 'I can explain differences between concepts. Which specific things would you like compared?',
            'similar' => 'I can help find similarities between concepts. Which specific things are you asking about?',
            'recommend' => 'I\'d be happy to make recommendations. What type of recommendations are you looking for?',
            'suggest' => 'I can offer suggestions. What area are you looking for suggestions in?',
            'best' => 'I can discuss what might be best for different situations. What specific area are you asking about?',
            'worst' => 'Understanding challenges is important. What specific area are you asking about?',
            'alternative' => 'I can suggest alternatives. What are you currently using or considering that you\'d like alternatives for?',
            'opinion' => 'While I don\'t have personal opinions, I can provide balanced perspectives on topics. What would you like to know more about?',
            'think' => 'I\'d be happy to share information and perspectives on that topic with more details from you.',
            'feel' => 'While I don\'t have feelings, I can provide information about human emotions or reactions to various situations.'
        ];
        
        foreach ($keywords as $keyword => $response) {
            if (strpos($message, $keyword) !== false) {
                return $response;
            }
        }
        
        return null;
    }
    
    private function addToHistory($message, $isUser = true) {
        // Add message to history
        $this->conversationHistory[] = [
            'message' => $message,
            'isUser' => $isUser,
            'timestamp' => time()
        ];
        
        // Keep history within max length
        if (count($this->conversationHistory) > $this->maxContextLength * 2) {
            array_shift($this->conversationHistory);
        }
        
        // Update context memory based on this message
        $this->updateContextMemory($message, $isUser);
    }
    
    private function updateContextMemory($message, $isUser) {
        if ($isUser) {
            // Extract potential topics from user messages
            $words = explode(' ', strtolower($message));
            foreach ($words as $word) {
                // Skip common words and very short words
                if (strlen($word) <= 3 || in_array($word, ['the', 'and', 'for', 'that', 'this', 'with', 'you', 'are', 'not'])) {
                    continue;
                }
                
                if (!isset($this->contextMemory[$word])) {
                    $this->contextMemory[$word] = 1;
                } else {
                    $this->contextMemory[$word]++;
                }
            }
        }
    }
    
    private function checkContextForResponse($message) {
        // If we have at least 2 messages in history
        if (count($this->conversationHistory) >= 2) {
            $lastBotMessage = null;
            $lastUserMessage = null;
            
            // Find the last bot and user messages
            for ($i = count($this->conversationHistory) - 1; $i >= 0; $i--) {
                $entry = $this->conversationHistory[$i];
                if (!$entry['isUser'] && $lastBotMessage === null) {
                    $lastBotMessage = $entry['message'];
                } else if ($entry['isUser'] && $lastUserMessage === null && $entry['message'] != $message) {
                    $lastUserMessage = $entry['message'];
                }
                
                if ($lastBotMessage !== null && $lastUserMessage !== null) {
                    break;
                }
            }
            
            // Check for follow-up questions
            if ($lastBotMessage !== null && $lastUserMessage !== null) {
                // Check for yes/no responses to questions
                if (preg_match('/(yes|yeah|yep|sure|ok|okay|no|nope|not really)/i', $message)) {
                    if (strpos($lastBotMessage, '?') !== false) {
                        if (preg_match('/(yes|yeah|yep|sure|ok|okay)/i', $message)) {
                            return "Great! Could you provide more details so I can give you a more specific response?";
                        } else if (preg_match('/(no|nope|not really)/i', $message)) {
                            return "I understand. Is there something else I can help you with?";
                        }
                    }
                }
                
                // Check for "why" follow-ups
                if (preg_match('/^why(\?|$|\s)/i', $message)) {
                    return "That's a good follow-up question. To explain further, could you specify which part of my previous response you'd like me to elaborate on?";
                }
                
                // Check for "how" follow-ups
                if (preg_match('/^how(\?|$|\s)/i', $message)) {
                    return "I'd be happy to explain how. Could you clarify which aspect you're asking about?";
                }
                
                // Check for "can you explain" follow-ups
                if (preg_match('/explain|clarify|elaborate/i', $message)) {
                    return "I'd be happy to explain in more detail. Which specific part would you like me to elaborate on?";
                }
            }
        }
        
        return null;
    }
    
    public function learnResponse($question, $answer) {
        $question = strtolower(trim($question));
        $this->learningData[$question] = $answer;
        $this->saveLearningData();
    }
    
    private function calculateSimilarity($str1, $str2) {
        // Enhanced similarity calculation using a combination of methods
        
        // Convert to lowercase and remove punctuation
        $str1 = strtolower(preg_replace('/[^\w\s]/', '', $str1));
        $str2 = strtolower(preg_replace('/[^\w\s]/', '', $str2));
        
        // If either string is empty after cleaning
        if (empty($str1) || empty($str2)) {
            return 0;
        }
        
        // Calculate word overlap
        $words1 = explode(' ', $str1);
        $words2 = explode(' ', $str2);
        $commonWords = array_intersect($words1, $words2);
        $wordOverlap = count($commonWords) / max(count($words1), count($words2));
        
        // Calculate Levenshtein similarity
        $levenshtein = levenshtein($str1, $str2);
        $maxLength = max(strlen($str1), strlen($str2));
        $levenshteinSimilarity = $maxLength > 0 ? 1 - ($levenshtein / $maxLength) : 1;
        
        // Combine both metrics with more weight on word overlap for longer strings
        $combinedSimilarity = ($wordOverlap * 0.7) + ($levenshteinSimilarity * 0.3);
        
        return $combinedSimilarity;
    }
    
    public function analyzeIntent($message) {
        $message = strtolower(trim($message));
        
        // Enhanced intent detection with more categories and better matching
        $intents = [
            'greeting' => ['hello', 'hi', 'hey', 'good morning', 'good afternoon', 'good evening', 'greetings'],
            'farewell' => ['bye', 'goodbye', 'see you', 'talk to you later', 'have a good day', 'until next time'],
            'thanks' => ['thank you', 'thanks', 'appreciate it', 'grateful', 'thank you so much'],
            'question' => ['what', 'who', 'where', 'when', 'why', 'how', '?', 'can you tell me', 'i want to know'],
            'help' => ['help', 'assist', 'support', 'need help', 'can you help', 'i need assistance'],
            'joke' => ['joke', 'funny', 'make me laugh', 'tell me something funny', 'humor'],
            'opinion' => ['what do you think', 'your opinion', 'do you believe', 'your thoughts'],
            'clarification' => ['what do you mean', 'i don\'t understand', 'clarify', 'explain', 'elaborate'],
            'agreement' => ['yes', 'yeah', 'sure', 'absolutely', 'correct', 'right', 'i agree'],
            'disagreement' => ['no', 'nope', 'not really', 'i disagree', 'incorrect', 'wrong'],
            'information' => ['tell me about', 'information on', 'details about', 'facts', 'data'],
            'personal' => ['your name', 'about you', 'who are you', 'what are you', 'your purpose'],
            'capability' => ['can you', 'are you able to', 'do you know how', 'is it possible'],
            'complaint' => ['not working', 'problem', 'issue', 'doesn\'t work', 'error', 'wrong', 'bad'],
            'praise' => ['good job', 'well done', 'great', 'excellent', 'amazing', 'awesome']
        ];
        
        // Score each intent category
        $intentScores = [];
        foreach ($intents as $intent => $keywords) {
            $score = 0;
            foreach ($keywords as $keyword) {
                // Exact match gets highest score
                if ($message === $keyword) {
                    $score += 10;
                }
                // Word boundary match gets medium score
                else if (preg_match('/\b' . preg_quote($keyword, '/') . '\b/i', $message)) {
                    $score += 5;
                }
                // Substring match gets lowest score
                else if (strpos($message, $keyword) !== false) {
                    $score += 2;
                }
            }
            $intentScores[$intent] = $score;
        }
        
        // Get the intent with the highest score
        arsort($intentScores);
        $topIntent = key($intentScores);
        
        // If no significant match found, return unknown
        if ($intentScores[$topIntent] < 2) {
            return 'unknown';
        }
        
        return $topIntent;
    }
    
    // Professional response formatter
    private function generateProfessionalResponse($message, $intent, $rawResponse = null) {
        $message = trim($message);
        $intent = $intent ?: 'unknown';
        
        // Helper to build bullet list
        $bullets = function(array $items) {
            return implode("\n", array_map(function($i){ return '- ' . $i; }, $items));
        };
        
        // If we have a concrete answer (jokes, greetings, learned), wrap lightly
        if ($rawResponse) {
            // Keep casual categories succinct
            if (in_array($intent, ['greeting','thanks','joke','farewell'])) {
                return $rawResponse;
            }
            
            // For informational/technical questions, add structure
            if (in_array($intent, ['question','information','technical','clarification','capability'])) {
                $sections = [
                    "Summary: " . $rawResponse,
                    "Next Steps:\n" . $bullets([
                        "Share any specific goal, constraints, or context",
                        "Tell me the environment (e.g., OS, tools, versions)",
                        "If relevant, paste error messages or sample input/output",
                    ])
                ];
                return implode("\n\n", $sections);
            }
            
            // Default: return the raw response
            return $rawResponse;
        }
        
        // No solid answer found — provide a professional, helpful fallback
        switch ($intent) {
            case 'complaint':
                return "Thanks for flagging that. Let’s get it working.\n\n" .
                    "Troubleshooting Steps:\n" . $bullets([
                        "Describe what you expected vs. what happened",
                        "Share exact error text or a screenshot",
                        "Tell me your setup (Windows/XAMPP, PHP version, browser)",
                        "List recent changes before the issue appeared",
                    ]) . "\n\n" .
                    "I’ll use that to diagnose and provide a fix or workaround.";
            case 'help':
                return "I can help. To give a precise answer, please include:\n\n" . $bullets([
                    "Goal you’re trying to achieve",
                    "Key constraints (time, tools, versions)",
                    "Any sample input/data or a snippet",
                ]);
            case 'question':
            case 'information':
            case 'technical':
                return "I can provide a thorough, step-by-step answer.\n\n" .
                    "To tailor it properly, please add:\n" . $bullets([
                        "Context (what you’re building or investigating)",
                        "Specifics (language, framework, versions)",
                        "Desired output or success criteria",
                    ]);
            default:
                return "I want to answer this clearly, but I need a bit more detail.\n\n" .
                    "Please share context, your goal, and any specifics so I can respond professionally and accurately.";
        }
    }
    
    // Get conversation history
    public function getConversationHistory() {
        return $this->conversationHistory;
    }
    
    // Clear conversation history
    public function clearConversationHistory() {
        $this->conversationHistory = [];
        $this->contextMemory = [];
    }
}
