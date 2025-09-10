<?php
// Load Composer's autoloader or require PHPMailer classes directly if not using Composer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Ensure you have these files available in your project
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // 서버 설정
    $mail->isSMTP();
    $mail->Host = 'smtp.example.com'; // SMTP 서버 주소
    $mail->SMTPAuth = true;
    $mail->Username = 'your-email@example.com'; // SMTP 사용자명
    $mail->Password = 'your-email-password'; // SMTP 비밀번호
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS 암호화 사용
    $mail->Port = 587; // 연결할 TCP 포트

    // 수신자 설정
    $mail->setFrom('from@example.com', 'Mailer');
    $mail->addAddress('recipient@example.com', 'Joe User'); // 수신자 추가

    // 내용 설정
    $mail->isHTML(true); // 이메일 포맷을 HTML로 설정
    $mail->CharSet = 'UTF-8'; // 문자 인코딩을 UTF-8로 설정

    // 한글 제목 및 본문
    $mail->Subject = '안녕하세요'; // 한글 제목
    $mail->Body    = '<p>안녕하세요, 이 이메일은 PHPMailer를 사용하여 보냈습니다.</p>'; // 한글 본문
    $mail->AltBody = '안녕하세요, 이 이메일은 PHPMailer를 사용하여 보냈습니다.'; // 한글 텍스트 본문 (HTML을 지원하지 않는 이메일 클라이언트를 위한 텍스트)

    $mail->send();
    echo '메시지가 전송되었습니다';
} catch (Exception $e) {
    echo "메시지를 전송할 수 없습니다. 오류: {$mail->ErrorInfo}";
}
?>
