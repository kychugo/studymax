<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireLogin();

$subject_code = $_GET['code'] ?? '';
$db = getDBConnection();

$stmt = $db->prepare("SELECT * FROM subjects WHERE subject_code = ?");
$stmt->execute([$subject_code]);
$subject = $stmt->fetch();

if (!$subject) {
    header('Location: ../dashboard.php');
    exit();
}

$user_id = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $subject['subject_name_en']; ?> - StudyMax</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .chat-box { height: 400px; overflow-y: auto; border: 1px solid #ddd; padding: 15px; background: white; border-radius: 10px; }
        .message { margin-bottom: 10px; padding: 10px; border-radius: 10px; max-width: 80%; }
        .user-message { background-color: #007bff; color: white; align-self: flex-end; margin-left: auto; }
        .ai-message { background-color: #f1f0f0; color: black; align-self: flex-start; }
        .sidebar { height: 100vh; background: #343a40; color: white; padding-top: 20px; position: fixed; width: 250px; }
        .main-content { margin-left: 260px; padding: 20px; }
    </style>
</head>
<body class="bg-light">
    <div class="sidebar">
        <div class="px-3">
            <h3>StudyMax</h3>
            <hr>
            <ul class="nav nav-pills flex-column">
                <li class="nav-item"><a href="../dashboard.php" class="nav-link text-white"><i class="bi bi-house-door me-2"></i>Dashboard</a></li>
                <li class="nav-item"><a href="#" class="nav-link active"><i class="bi bi-book me-2"></i><?php echo $subject['subject_name_en']; ?></a></li>
            </ul>
            <hr>
            <h5>Tools</h5>
            <ul class="nav nav-pills flex-column">
                <li class="nav-item"><a href="#" onclick="showSection('chat')" class="nav-link text-white"><i class="bi bi-chat-dots me-2"></i>AI Chatbot</a></li>
                <li class="nav-item"><a href="#" onclick="showSection('questions')" class="nav-link text-white"><i class="bi bi-question-circle me-2"></i>Practice Questions</a></li>
                <li class="nav-item"><a href="#" onclick="showSection('special')" class="nav-link text-white"><i class="bi bi-star me-2"></i>Special Features</a></li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <h1 class="mb-4"><?php echo $subject['subject_name_en']; ?> (<?php echo $subject['subject_name_zh']; ?>)</h1>

        <!-- Chat Section -->
        <div id="chat-section" class="section">
            <div class="card">
                <div class="card-header bg-primary text-white">AI Tutor for <?php echo $subject['subject_name_en']; ?></div>
                <div class="card-body">
                    <div id="chat-box" class="chat-box d-flex flex-column mb-3">
                        <div class="message ai-message">Hello! I'm your StudyMax AI tutor for <?php echo $subject['subject_name_en']; ?>. How can I help you today?</div>
                    </div>
                    <div class="input-group">
                        <input type="text" id="chat-input" class="form-control" placeholder="Ask a question...">
                        <button class="btn btn-primary" onclick="sendMessage()">Send</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Questions Section -->
        <div id="questions-section" class="section d-none">
            <div class="card">
                <div class="card-header bg-success text-white">Question Generator</div>
                <div class="card-body">
                    <p>Select a topic to generate practice questions:</p>
                    <div class="input-group mb-3">
                        <input type="text" id="topic-input" class="form-control" placeholder="e.g. Calculus, Photosynthesis...">
                        <button class="btn btn-success" onclick="generateQuestions()">Generate</button>
                    </div>
                    <div id="questions-container"></div>
                </div>
            </div>
        </div>

        <!-- Special Features Section -->
        <div id="special-section" class="section d-none">
            <div class="card">
                <div class="card-header bg-warning text-dark">Special Features</div>
                <div class="card-body">
                    <div class="row" id="special-features-container">
                        <!-- Content will be loaded dynamically or included via PHP -->
                        <?php include 'features_' . strtolower($subject_code) . '.php'; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function showSection(section) {
            $('.section').addClass('d-none');
            $('#' + section + '-section').removeClass('d-none');
        }

        function sendMessage() {
            const input = $('#chat-input').val();
            if (!input) return;

            $('#chat-box').append('<div class="message user-message">' + input + '</div>');
            $('#chat-input').val('');
            $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);

            $.post('api_chat.php', {
                message: input,
                subject_id: <?php echo $subject['id']; ?>,
                subject_name: '<?php echo $subject['subject_name_en']; ?>'
            }, function(data) {
                if (data.reply) {
                    $('#chat-box').append('<div class="message ai-message">' + data.reply + '</div>');
                } else {
                    $('#chat-box').append('<div class="message ai-message text-danger">Error connecting to AI.</div>');
                }
                $('#chat-box').scrollTop($('#chat-box')[0].scrollHeight);
            }, 'json');
        }

        function generateQuestions() {
            const topic = $('#topic-input').val();
            if (!topic) return;

            $('#questions-container').html('<div class="text-center"><div class="spinner-border text-primary"></div><p>Generating questions...</p></div>');

            $.post('api_generate_questions.php', {
                topic: topic,
                subject_id: <?php echo $subject['id']; ?>,
                subject_name: '<?php echo $subject['subject_name_en']; ?>'
            }, function(data) {
                if (data.questions) {
                    let html = '';
                    data.questions.forEach((q, index) => {
                        html += '<div class="card mb-3"><div class="card-body">';
                        html += '<h5>Q' + (index+1) + ': ' + q.question + '</h5>';
                        q.options.forEach((opt, i) => {
                            html += '<div class="form-check"><input class="form-check-input" type="radio" name="q'+index+'" value="'+i+'"> <label class="form-check-label">'+opt+'</label></div>';
                        });
                        html += '<button class="btn btn-sm btn-info mt-2" onclick="checkAnswer('+index+', '+q.correct+', \''+q.explanation+'\')">Check Answer</button>';
                        html += '<div id="feedback-'+index+'" class="mt-2"></div>';
                        html += '</div></div>';
                    });
                    $('#questions-container').html(html);
                } else {
                    $('#questions-container').html('<p class="text-danger">Failed to generate questions.</p>');
                }
            }, 'json');
        }

        function checkAnswer(qIndex, correctIndex, explanation) {
            const selected = $('input[name="q'+qIndex+'"]:checked').val();
            if (selected == undefined) return;

            const feedback = $('#feedback-'+qIndex);
            if (selected == correctIndex) {
                feedback.html('<div class="alert alert-success">Correct! '+explanation+'</div>');
                // Award XP via API
                $.post('../api_award_xp.php', { xp: 10 });
            } else {
                feedback.html('<div class="alert alert-danger">Incorrect. The correct answer was ' + (parseInt(correctIndex)+1) + '. '+explanation+'</div>');
            }
        }

        function runSpecial(feature, inputId, code) {
            const text = $('#' + inputId).val();
            if (!text) return;
            $('#' + feature + '-result').html('<div class="spinner-border spinner-border-sm"></div> Processing...');
            $.post('api_special.php', { feature: feature, content: text, subject_code: code }, function(data) {
                $('#' + feature + '-result').html('<div class="alert alert-info shadow-sm" style="white-space: pre-wrap;">' + data.result + '</div>');
            }, 'json');
        }
    </script>
</body>
</html>
