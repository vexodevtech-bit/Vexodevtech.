<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$subject = trim($_POST["subject"] ?? "");
$message = trim($_POST["message"] ?? "");

if ($name === "" || $email === "" || $subject === "" || $message === "") {
    echo "<script>alert('Wypełnij wszystkie pola formularza.'); window.location.href='index.html#contact';</script>";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Podaj poprawny adres email.'); window.location.href='index.html#contact';</script>";
    exit;
}

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'vexodevtech@gmail.com';
    $mail->Password   = 'sqou khzf fcml lehl';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom('vexodevtech@gmail.com', 'Formularz Kontaktowy Portfolio');
    $mail->addAddress('vexodevtech@gmail.com');
    $mail->addReplyTo($email, $name);

  $mail->isHTML(true);
$mail->Subject = 'Nowa wiadomość: ' . $subject;

$safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$safeSubject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
$safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

$mail->Body = "
<div style='margin:0;padding:0;background:#0b1020;font-family:Arial,sans-serif;color:#f3f4f6;'>
  <div style='max-width:680px;margin:0 auto;padding:32px 20px;'>
    <div style='background:#11182d;border:1px solid rgba(255,255,255,0.08);border-radius:18px;overflow:hidden;'>
      
      <div style='padding:24px 28px;background:linear-gradient(135deg,#ff3b3b,#d91c1c);color:#0b0b0b;'>
        <div style='font-size:12px;letter-spacing:.18em;text-transform:uppercase;font-weight:700;opacity:.85;'>
          Formularz kontaktowy
        </div>
        <h1 style='margin:10px 0 0;font-size:28px;line-height:1.1;font-weight:800;'>
          Nowa wiadomość
        </h1>
      </div>

      <div style='padding:28px;'>
        <p style='margin:0 0 22px;font-size:15px;line-height:1.7;color:#cbd5e1;'>
          Otrzymałeś nową wiadomość ze strony portfolio.
        </p>

        <table role='presentation' width='100%' cellspacing='0' cellpadding='0' style='border-collapse:collapse;'>
          <tr>
            <td style='padding:14px 16px;border:1px solid rgba(255,255,255,0.08);border-radius:12px;background:#0b1020;'>
              <div style='font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:#94a3b8;margin-bottom:6px;'>Imię i nazwisko</div>
              <div style='font-size:16px;font-weight:700;color:#ffffff;'>$safeName</div>
            </td>
          </tr>
        </table>

        <div style='height:12px;'></div>

        <table role='presentation' width='100%' cellspacing='0' cellpadding='0' style='border-collapse:collapse;'>
          <tr>
            <td style='padding:14px 16px;border:1px solid rgba(255,255,255,0.08);border-radius:12px;background:#0b1020;'>
              <div style='font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:#94a3b8;margin-bottom:6px;'>Email</div>
              <div style='font-size:16px;font-weight:700;color:#ffffff;'>$safeEmail</div>
            </td>
          </tr>
        </table>

        <div style='height:12px;'></div>

        <table role='presentation' width='100%' cellspacing='0' cellpadding='0' style='border-collapse:collapse;'>
          <tr>
            <td style='padding:14px 16px;border:1px solid rgba(255,255,255,0.08);border-radius:12px;background:#0b1020;'>
              <div style='font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:#94a3b8;margin-bottom:6px;'>Temat</div>
              <div style='font-size:16px;font-weight:700;color:#ffffff;'>$safeSubject</div>
            </td>
          </tr>
        </table>

        <div style='height:12px;'></div>

        <table role='presentation' width='100%' cellspacing='0' cellpadding='0' style='border-collapse:collapse;'>
          <tr>
            <td style='padding:16px;border:1px solid rgba(255,255,255,0.08);border-radius:12px;background:#0b1020;vertical-align:top;'>
              <div style='font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:#94a3b8;margin-bottom:8px;'>Wiadomość</div>
              <div style='font-size:15px;line-height:1.8;color:#e5e7eb;'>$safeMessage</div>
            </td>
          </tr>
        </table>
      </div>

      <div style='padding:18px 28px;border-top:1px solid rgba(255,255,255,0.08);background:#0d1326;color:#94a3b8;font-size:12px;'>
        Vexodevtech Portfolio • Automatyczna wiadomość z formularza kontaktowego
      </div>
    </div>
  </div>
</div>
";

$mail->AltBody =
    "Nowa wiadomość z formularza kontaktowego\n\n" .
    "Imię i nazwisko: $name\n" .
    "Email: $email\n" .
    "Temat: $subject\n\n" .
    "Wiadomość:\n$message";

    $mail->send();

    header("Location: index.html?status=success#contact");
exit;

} catch (Exception $e) {
    header("Location: index.html?status=error#contact");
exit;
}
?>