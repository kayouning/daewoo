<?php
// Load Composer's autoloader
//require 'vendor/autoload.php';
//require_once 'PHPMailer-master/src/PHPMailer.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

// include 'PHPMailer-master/src/Exception.php';
// include 'PHPMailer-master/src/PHPMailer.php';
// include 'PHPMailer-master/src/SMTP.php';

// Include the database connection file
include 'db_connection.php';

// Function to generate a temporary password
function generateTemporaryPassword()
{
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    return substr(str_shuffle($chars), 0, 10);
}

// Function to send email
function sendEmail($to, $subject, $body)
{


    $mail = new PHPMailer(true);

    try {



        $mail->isSMTP();
        ////  ----> 여기부터 
        $mail->Host = 'smtp.naver.com'; // Set the SMTP server to send through
        $mail->SMTPAuth = true;
        $mail->Username = 'ejhy1027@naver.com'; // SMTP username
        $mail->Password = 'cjsl1126611!'; // SMTP password
        //$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 465;
        $mail->SMTPSecure = "ssl";

        // 내용 설정
        $mail->isHTML(true); // 이메일 포맷을 HTML로 설정
        $mail->CharSet = 'UTF-8'; // 문자 인코딩을 UTF-8로 설정

        // Recipients
        $mail->setFrom('ejhy1027@naver.com', '웹 사이트 관리자입니다');
        $mail->addAddress($to);
        /// ----> 여기까지 변경입니다.

        // 한글 제목 및 본문
        $mail->Subject = '안녕하세요'; // 한글 제목
        $mail->Body    = '<p>안녕하세요, 이 이메일은 PHPMailer를 사용하여 보냈습니다.</p>'; // 한글 본문
        $mail->AltBody = '안녕하세요, 이 이메일은 PHPMailer를 사용하여 보냈습니다.';
        // 한글 텍스트 본문 (HTML을 지원하지 않는 이메일 클라이언트를 위한 텍스트)




        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = strip_tags($body);

        $mail->send();

        //echo "이메일고" . $to. $subject. $body;

        return true;
    } catch (Exception $e) {
        return "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_POST['user_id'];

    // Connect to the database
    $conn = openConnection();

    // Prepare the SQL statement to fetch the user's email
    $sql = "SELECT email FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die(json_encode(['error' => 'Error preparing statement: ' . $conn->error]));
    }

    // Bind parameters and execute the statement
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $stmt->bind_result($email);

    // Check if the email was fetched successfully
    if ($stmt->fetch()) {

        // Generate and hash the temporary password
        $temp_password = generateTemporaryPassword();


        $hashed_temp_password = password_hash($temp_password, PASSWORD_DEFAULT);

        // $email_sent = sendEmail($email, 'Your Temporary Password', 'Your temporary password is: ' . $temp_password);


        // Prepare the SQL statement to update the user's password
        $update_sql = "UPDATE users SET password = ? WHERE username = ?";
        //echo "확인1";
        $stmt->close();  ///한개의 $con 에서 동시에 2개의 $conn->prepare()를 열수 없다 그래서 update 하기 전
        // select 해서 열어 놓은 $conn->prepare() 즉  $stmt 를 닫고 새로 열어야 한다.


        $update_stmt = $conn->prepare($update_sql);
        echo "확인2";
        if ($update_stmt === false) {

            die(json_encode(['error' => 'Error preparing update statement: ' . $conn->error]));
        }


        // Bind parameters and execute the update statement
        $update_stmt->bind_param("ss", $hashed_temp_password, $user_id);
        if ($update_stmt->execute()) {
            // Send the email with the temporary password
            $email_sent = sendEmail($email, 'Your Temporary Password', 'Your temporary password is: ' . $temp_password);
            if ($email_sent === true) {
                echo json_encode(['success' => '임시 비밀번호가 귀하의 이메일 주소로 전송되었습니다.']);
            } else {
                echo json_encode(['error' => $email_sent]); // Display PHPMailer error
            }
        } else {
            echo json_encode(['error' => '비밀번호 업데이트에 실패했습니다.']);
        }

        // Close the update statement
        $update_stmt->close();
    } else {
        echo json_encode(['error' => '해당 ID로 등록된 사용자를 찾을 수 없습니다.']);
        $stmt->close();
    }

    // Close the fetch statement and the connection
    //$stmt->close();
    closeConnection($conn);
} else {
    echo json_encode(['error' => '유효하지 않은 요청 방법입니다.']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>비밀번호 재설정</title>
</head>

<body>
    <h2>비밀번호 재설정</h2>
    <form id="passwordRetrievalForm">
        <label for="user_id">Username:</label>
        <input type="text" id="user_id" name="user_id" required>
        <button type="submit">재설정</button>
    </form>

    <p id="message"></p>

    <script>
        document.getElementById('passwordRetrievalForm').addEventListener('submit', function(event) {
            event.preventDefault();

            const formData = new FormData(this);
            fetch('password_retrieval.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    const messageElement = document.getElementById('message');
                    if (data.success) {
                        messageElement.textContent = data.success;
                        messageElement.style.color = 'green';
                    } else {
                        messageElement.textContent = data.error;
                        messageElement.style.color = 'red';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('message').textContent = 'An error occurred. Please try again.';
                });
        });
    </script>
</body>

</html>