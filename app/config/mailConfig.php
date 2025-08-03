<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';


//La pretti
/*
function enviarCodigo2FA($para, $codigo)
{
  $mail = new PHPMailer(true);

  try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'laraza2320@gmail.com';     // Tu correo Gmail (cambiar por la pretti)
    $mail->Password = 'gzehkqyxyozvyjzb';    // Clave de aplicación, no tu contraseña real
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('laraza2320@gmail.com', 'La Pretti');
    $mail->addAddress($para);

    $mail->isHTML(true);
    $mail->Subject = 'Verificacion de Codigo - La Pretti SPA';

    $mail->Body = '
  <div style="font-family: Arial, sans-serif; background-color: #f7fdfb; padding: 20px; border-radius: 10px; max-width: 600px; margin: auto; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <div style="text-align: center;">
      <img src="assets/img/config/micropigmentacion.jpg" alt="La Pretti" style="width: 80px; height: auto; margin-bottom: 10px;" />
      <h2 style="color: #6dd1a4;">¡Hola, bella!</h2>
      <p style="font-size: 16px; color: #444;">Gracias por confiar en <strong>La Pretti Spa</strong>, tu espacio de relajación, belleza y bienestar.</p>
    </div>

    <div style="background-color: #ffffff; padding: 20px; margin-top: 20px; border-radius: 8px; text-align: center;">
      <p style="font-size: 18px; color: #333;">Tu código de verificación es:</p>
      <p style="font-size: 36px; font-weight: bold; color: #6dd1a4; letter-spacing: 3px;">' . $codigo . '</p>
    </div>

    <div style="margin-top: 30px; font-size: 14px; color: #555; text-align: center;">
      <p>Si no solicitaste este código, por favor ignora este mensaje.</p>
      <p style="margin-top: 20px;">Con cariño, <br><strong>La Pretti Spa</strong> 💆‍♀️</p>
      <small style="color: #999;">Bogotá, Colombia | contacto@lapretti.com</small>
    </div>
  </div>
';

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("Mailer Error: {$mail->ErrorInfo}");
    return false;
  }
}
function enviarConfirmacionCita($correoDestino, $nombreCliente, $citasResumen = [])
{

  $mail = new PHPMailer(true);

  try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'laraza2320@gmail.com';
    $mail->Password = 'gzehkqyxyozvyjzb';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('laraza2320@gmail.com', 'La Pretti');
    $mail->addAddress($correoDestino);

    $mail->isHTML(true);
    $mail->Subject = 'Confirmacion de tu cita - La Pretti Spa';

    // Cuerpo del correo HTML con múltiples citas
    $htmlBody = '
  <div style="font-family: Arial, sans-serif; background-color: #f7fdfb; padding: 20px; border-radius: 10px; max-width: 600px; margin: auto; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <div style="text-align: center;">
      <img src="https://lapretti.com/assets/img/config/micropigmentacion.jpg" alt="La Pretti Spa" style="width: 80px; height: auto; margin-bottom: 10px;" />
      <h2 style="color: #6dd1a4;">¡Hola ' . htmlspecialchars($nombreCliente) . '!</h2>
      <p style="font-size: 16px; color: #444;">Gracias por reservar con <strong>La Pretti Spa</strong>, tu espacio de relajación, belleza y bienestar.</p>
    </div>

    <div style="background-color: #ffffff; padding: 20px; margin-top: 20px; border-radius: 8px;">
      <h3 style="color: #333; text-align: center;">Te confirmamos tus próximas citas:</h3>
      <ul style="list-style-type: none; padding: 0; font-size: 15px; color: #555;">';

    foreach ($citasResumen as $cita) {
      $htmlBody .= '
        <li style="margin-bottom: 12px; padding: 10px; background: #f0f9f6; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
          <strong>Servicio:</strong> ' . htmlspecialchars($cita['servicio']) . '<br>
          <strong>Fecha:</strong> ' . htmlspecialchars($cita['fecha']) . '<br>
          <strong>Hora:</strong> ' . htmlspecialchars($cita['hora']) . '
        </li>';
    }

    $htmlBody .= '
      </ul>
    </div>

    <div style="margin-top: 30px; font-size: 14px; color: #555; text-align: center;">
      <p>¡Te esperamos con mucho gusto! 💆‍♀️</p>
      <p style="margin-top: 20px;">Con cariño,<br><strong>La Pretti Spa</strong></p>
      <small style="color: #999;">Bogotá, Colombia | contacto@lapretti.com</small>
    </div>
  </div>';


    $mail->Body = $htmlBody;

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("Error al enviar correo de confirmación: {$mail->ErrorInfo}");
    return false;
  }
}
function enviarRecordatorioCitasAgrupadas($correoDestino, $nombreCliente, $citasResumen = [])
{
  $mail = new PHPMailer(true);

  try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'laraza2320@gmail.com';
    $mail->Password = 'gzehkqyxyozvyjzb';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('laraza2320@gmail.com', 'La Pretti Spa');
    $mail->addAddress($correoDestino, $nombreCliente);
    $mail->isHTML(true);
    $mail->Subject = 'Recordatorio de tus próximas citas - La Pretti Spa';

    $htmlBody = '
    <div style="font-family: Arial, sans-serif; background-color: #f7fdfb; padding: 30px; border-radius: 14px; max-width: 650px; margin: auto; box-shadow: 0 6px 18px rgba(0,0,0,0.1);">
      <div style="text-align: center; margin-bottom: 25px;">
        <img src="https://lapretti.com/assets/img/config/micropigmentacion.jpg" alt="La Pretti Spa" style="width: 100px; height: auto; margin-bottom: 15px;" />
        <h2 style="color: #6dd1a4; font-size: 24px; margin: 0;">¡Hola ' . htmlspecialchars($nombreCliente) . '!</h2>
        <p style="font-size: 16px; color: #444; margin-top: 8px;">Este es un recordatorio de tus próximas citas con <strong>La Pretti Spa</strong>.</p>
      </div>

      <div style="background-color: #ffffff; padding: 25px; border-radius: 10px;">
        <h3 style="color: #333; text-align: center; font-size: 20px; margin-bottom: 20px;">Resumen de citas en las próximas 24 horas:</h3>
        <ul style="list-style: none; padding: 0; margin: 0; font-size: 15px; color: #555;">';

    foreach ($citasResumen as $cita) {
      $htmlBody .= '
          <li style="margin-bottom: 15px; padding: 15px; background: #f0f9f6; border-left: 5px solid #6dd1a4; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
            <strong>Servicio:</strong> ' . htmlspecialchars($cita['servicio']) . '<br>
            <strong>Fecha:</strong> ' . htmlspecialchars($cita['fecha']) . '<br>
            <strong>Hora:</strong> ' . htmlspecialchars($cita['hora']) . '
          </li>';
    }

    $htmlBody .= '
        </ul>
      </div>

      <div style="margin-top: 35px; font-size: 14px; color: #555; text-align: center;">
        <p>¡Te esperamos con mucho gusto! 💆‍♀️</p>
        <p style="margin-top: 20px;">Con cariño,<br><strong>La Pretti Spa</strong></p>
        <small style="color: #999;">Si no reconoces alguna cita, contáctanos.<br>Bogotá, Colombia | contacto@lapretti.com</small>
      </div>
    </div>';

    $mail->Body = $htmlBody;

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("Error al enviar correo de recordatorio agrupado: {$mail->ErrorInfo}");
    return false;
  }
}


function enviarCodigoRecuperar($para, $codigo)
{
  $mail = new PHPMailer(true);

  try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'laraza2320@gmail.com';     // Tu correo Gmail
    $mail->Password = 'gzehkqyxyozvyjzb';          // Clave de aplicación
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('laraza2320@gmail.com', 'La Pretti');
    $mail->addAddress($para);

    $mail->isHTML(true);
    $mail->Subject = 'Recuperación de Contraseña - La Pretti SPA';

    $mail->Body = '
  <div style="font-family: Arial, sans-serif; background-color: #f7fdfb; padding: 20px; border-radius: 10px; max-width: 600px; margin: auto; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <div style="text-align: center;">
      <img src="assets/img/config/micropigmentacion.jpg" alt="La Pretti" style="width: 80px; height: auto; margin-bottom: 10px;" />
      <h2 style="color: #6dd1a4;">¿Olvidaste tu contraseña?</h2>
      <p style="font-size: 16px; color: #444;">No te preocupes, estamos aquí para ayudarte. Usa el siguiente código para recuperar el acceso a tu cuenta en <strong>La Pretti Spa</strong>.</p>
    </div>

    <div style="background-color: #ffffff; padding: 20px; margin-top: 20px; border-radius: 8px; text-align: center;">
      <p style="font-size: 18px; color: #333;">Tu código de recuperación es:</p>
      <p style="font-size: 36px; font-weight: bold; color: #6dd1a4; letter-spacing: 3px;">' . $codigo . '</p>
    </div>

    <div style="margin-top: 30px; font-size: 14px; color: #555; text-align: center;">
      <p>Este código es válido por un corto período de tiempo. Si no solicitaste esta recuperación, puedes ignorar este mensaje.</p>
      <p style="margin-top: 20px;">Con cariño, <br><strong>La Pretti Spa</strong> 💖</p>
      <small style="color: #999;">Bogotá, Colombia | contacto@lapretti.com</small>
    </div>
  </div>
';

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("Mailer Error: {$mail->ErrorInfo}");
    return false;
  }
}
*/

function enviarCodigo2FA($para, $codigo)
{
  $mail = new PHPMailer(true);

  try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'laraza2320@gmail.com';     // Tu correo Gmail (cambiar por la pretti)
    $mail->Password = 'gzehkqyxyozvyjzb';    // Clave de aplicación, no tu contraseña real
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('laraza2320@gmail.com', 'Mariah');
    $mail->addAddress($para);

    $mail->isHTML(true);
    $mail->Subject = 'Verificacion de Codigo - Mariah SPA';

    $mail->Body = '
<div style="font-family: Arial, sans-serif; background-color: #fdf7f9; padding: 20px; border-radius: 10px; max-width: 600px; margin: auto; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
  <div style="text-align: center;">
    <h2 style="color: #f59bb0;">¡Hola, bella!</h2>
    <p style="font-size: 16px; color: #444;">Gracias por confiar en <strong>Mariah Spa</strong>, tu espacio de relajación, belleza y bienestar.</p>
  </div>

  <div style="background-color: #ffffff; padding: 20px; margin-top: 20px; border-radius: 8px; text-align: center;">
    <p style="font-size: 18px; color: #333;">Tu código de verificación es:</p>
    <p style="font-size: 36px; font-weight: bold; color: #f59bb0; letter-spacing: 3px;">' . $codigo . '</p>
  </div>

  <div style="margin-top: 30px; font-size: 14px; color: #555; text-align: center;">
    <p>Si no solicitaste este código, por favor ignora este mensaje.</p>
    <p style="margin-top: 20px;">Con cariño, <br><strong>Mariah Spa</strong> 💆‍♀️</p>
    <small style="color: #999;">Bogotá, Colombia | nailsstudiosmariah@gmial.com</small>
  </div>
</div>
';

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("Mailer Error: {$mail->ErrorInfo}");
    return false;
  }
}

function enviarConfirmacionCita($correoDestino, $nombreCliente, $citasResumen = [])
{

  $mail = new PHPMailer(true);

  try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'laraza2320@gmail.com';
    $mail->Password = 'gzehkqyxyozvyjzb';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('laraza2320@gmail.com', 'Mariah');
    $mail->addAddress($correoDestino);

    $mail->isHTML(true);
    $mail->Subject = 'Confirmacion de tu cita - Mariah Spa';

    // Cuerpo del correo HTML con múltiples citas
    $htmlBody = '<div style="font-family: Arial, sans-serif; background-color: #fdf7f9; padding: 20px; border-radius: 10px; max-width: 600px; margin: auto; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
  <div style="text-align: center;">
    <h2 style="color: #f59bb0;">¡Hola ' . htmlspecialchars($nombreCliente) . '!</h2>
    <p style="font-size: 16px; color: #444;">Gracias por reservar con <strong>Mariah Spa</strong>, tu espacio de relajación, belleza y bienestar.</p>
  </div>

  <div style="background-color: #ffffff; padding: 20px; margin-top: 20px; border-radius: 8px;">
    <h3 style="color: #333; text-align: center;">Te confirmamos tus próximas citas:</h3>
    <ul style="list-style-type: none; padding: 0; font-size: 15px; color: #555;">';

    foreach ($citasResumen as $cita) {
      $htmlBody .= '
    <li style="margin-bottom: 12px; padding: 10px; background: #fef1f5; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
      <strong>Servicio:</strong> ' . htmlspecialchars($cita['servicio']) . '<br>
      <strong>Fecha:</strong> ' . htmlspecialchars($cita['fecha']) . '<br>
      <strong>Hora:</strong> ' . htmlspecialchars($cita['hora']) . '
    </li>';
    }

    $htmlBody .= '
    </ul>
  </div>

  <div style="margin-top: 30px; font-size: 14px; color: #555; text-align: center;">
    <p>¡Te esperamos con mucho gusto! 💆‍♀️</p>
    <p style="margin-top: 20px;">Con cariño,<br><strong>Mariah Spa</strong></p>
    <small style="color: #999;">Bogotá, Colombia | nailsstudiosmariah@gmial.com</small>
  </div>
</div>';


    $mail->Body = $htmlBody;

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("Error al enviar correo de confirmación: {$mail->ErrorInfo}");
    return false;
  }
}


function enviarRecordatorioCitasAgrupadas($correoDestino, $nombreCliente, $citasResumen = [])
{
  $mail = new PHPMailer(true);

  try {
    // Configuración del servidor SMTP
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'laraza2320@gmail.com';
    $mail->Password = 'gzehkqyxyozvyjzb';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Configuración del mensaje
    $mail->setFrom('laraza2320@gmail.com', 'Mariah Spa');
    $mail->addAddress($correoDestino, $nombreCliente);
    $mail->isHTML(true);
    $mail->Subject = 'Recordatorio de tus próximas citas - Mariah Spa';

    // Cuerpo HTML del mensaje
    $htmlBody = '
    <div style="font-family: Arial, sans-serif; background-color: #fbeaf4; padding: 20px; border-radius: 10px; max-width: 600px; margin: auto; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
      <div style="text-align: center;">
        <h2 style="color: #d69cb0;">¡Hola ' . htmlspecialchars($nombreCliente) . '!</h2>
        <p style="font-size: 16px; color: #555;">Este es un recordatorio de tus próximas citas con <strong>Mariah Spa</strong>.</p>
      </div>

      <div style="background-color: #ffffff; padding: 20px; margin-top: 20px; border-radius: 8px; border: 1px solid #e4c2d4;">
        <h3 style="color: #d69cb0; text-align: center;">Resumen de citas en las próximas 24 horas:</h3>
        <ul style="list-style-type: none; padding: 0; font-size: 15px; color: #555;">';

    foreach ($citasResumen as $cita) {
      $htmlBody .= '
          <li style="margin-bottom: 12px; padding: 12px; background: #f9e3ef; border-left: 4px solid #d69cb0; border-radius: 6px;">
            <strong>Servicio:</strong> ' . htmlspecialchars($cita['servicio']) . '<br>
            <strong>Fecha:</strong> ' . htmlspecialchars($cita['fecha']) . '<br>
            <strong>Hora:</strong> ' . htmlspecialchars($cita['hora']) . '
          </li>';
    }

    $htmlBody .= '
        </ul>
      </div>

      <div style="margin-top: 30px; font-size: 14px; color: #666; text-align: center;">
        <p>¡Te esperamos con mucho gusto! 💆‍♀️</p>
        <p style="margin-top: 20px;">Con cariño,<br><strong>MariahSpa</strong></p>
        <small style="color: #aaa;">Si no reconoces alguna cita, contáctanos.<br>Bogotá, Colombia | nailsstudiosmariah@gmial.com</small>
      </div>
    </div>';

    $mail->Body = $htmlBody;

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("Error al enviar correo de recordatorio agrupado: {$mail->ErrorInfo}");
    return false;
  }
}


function enviarCodigoRecuperar($para, $codigo)
{
  $mail = new PHPMailer(true);

  try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'laraza2320@gmail.com';     // Tu correo Gmail
    $mail->Password = 'gzehkqyxyozvyjzb';          // Clave de aplicación
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('laraza2320@gmail.com', 'Mariah');
    $mail->addAddress($para);

    $mail->isHTML(true);
    $mail->Subject = 'Recuperación de Contraseña - Mariah SPA';

    $mail->Body = '
  <div style="font-family: Arial, sans-serif; background-color: #f8f9fa; padding: 20px; border-radius: 10px; max-width: 600px; margin: auto; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <div style="text-align: center;">
      <h2 style="color: #e88b99;">¿Olvidaste tu contraseña?</h2>
      <p style="font-size: 16px; color: #444;">No te preocupes, estamos aquí para ayudarte. Usa el siguiente código para recuperar el acceso a tu cuenta en <strong>Mariah Spa</strong>.</p>
    </div>

    <div style="background-color: #ffffff; padding: 20px; margin-top: 20px; border-radius: 8px; text-align: center;">
      <p style="font-size: 18px; color: #333;">Tu código de recuperación es:</p>
      <p style="font-size: 36px; font-weight: bold; color: #e88b99; letter-spacing: 3px;">' . $codigo . '</p>
    </div>

    <div style="margin-top: 30px; font-size: 14px; color: #555; text-align: center;">
      <p>Este código es válido por un corto período de tiempo. Si no solicitaste esta recuperación, puedes ignorar este mensaje.</p>
      <p style="margin-top: 20px;">Con cariño, <br><strong>Mariah Spa</strong> 💖</p>
      <small style="color: #999;">Bogotá, Colombia | nailsstudiosmariah@gmial.com</small>
    </div>
  </div>
';

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("Mailer Error: {$mail->ErrorInfo}");
    return false;
  }
}
