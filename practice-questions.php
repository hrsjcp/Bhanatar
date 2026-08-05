<?php
require_once 'config/constants.php';
require_once 'config/db.php';
require_once 'common_files/auth_admin.php';
$sql = "SELECT question,option1,option2,option3,option4,answer FROM questions WHERE status='Active' ORDER BY RAND() LIMIT 30";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width,initial-scale=1'>
    <title>Practice Questions</title>
    <?php require_once 'common_files/third_party_urls.php'; ?>
    <style>
        body {
            background: #f4f6f9
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
            margin-bottom: 20px
        }

        .option {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin: 8px 0
        }

        .answer {
            display: none;
            background: #e8f5e9;
            border-left: 4px solid #198754;
            padding: 10px;
            margin-top: 10px
        }
    </style>
</head>

<body>
    <?php require_once 'common_files/navbar.php'; ?>
    <div class='container py-4 mt-5'>
        <div class='d-flex justify-content-between mb-3'>
            <h4>Practice Questions (Random Topics)</h4><a href='practice-questions.php' class='btn btn-sm btn-primary'>Refresh Questions</a>
        </div>
        <?php $i = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            $opts = [1 => $row['option1'], 2 => $row['option2'], 3 => $row['option3'], 4 => $row['option4']];
            $letters = [1 => 'A', 2 => 'B', 3 => 'C', 4 => 'D']; ?>
            <div class='card'>
                <div class='card-body'>
                    <h5>Question <?php echo $i; ?></h5>
                    <p><strong><?php echo htmlspecialchars($row['question']); ?></strong></p>
                    <div class='option'>A. <?php echo htmlspecialchars($row['option1']); ?></div>
                    <div class='option'>B. <?php echo htmlspecialchars($row['option2']); ?></div>
                    <div class='option'>C. <?php echo htmlspecialchars($row['option3']); ?></div>
                    <div class='option'>D. <?php echo htmlspecialchars($row['option4']); ?></div>
                    <button class='btn btn-sm btn-outline-success' onclick="toggleAnswer('a<?php echo $i; ?>')">Show Answer</button>
                    <div class='answer' id='a<?php echo $i; ?>'><strong>Correct Answer: <?php echo $letters[$row['answer']] . '. ' . htmlspecialchars($opts[$row['answer']]); ?></strong></div>
                </div>
            </div>
        <?php $i++;
        } ?>
    </div>
    <script>
        function toggleAnswer(id) {
            var e = document.getElementById(id);
            e.style.display = (e.style.display === 'block') ? 'none' : 'block';
        }
    </script>
    <?php include 'common_files/direct_access.php' ?>
    <?php include 'common_files/footer.php'; ?>
</body>

</html>