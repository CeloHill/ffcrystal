<?php
namespace App\Controllers;

use App\Init\Init;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

class EmailController extends Init
{

    private function config(){
        $retorno['host']       = 'smtp.hostinger.com';
        $retorno['SMTPAuth']   = true;
        $retorno['Username']   = 'naoresponda@ffcrystal.com';
        $retorno['Password']   = 'AJKSHGFK98571kjashfa$%¨&*';
        $retorno['SMTPSecure'] = 'tls';
        $retorno['Port']       = 587;

        return $retorno;
    }
    
    public function cadastro($key, $usuario, $email){
        $mensagem['html']  = '<html style="box-sizing: border-box;"><head style="box-sizing: border-box;">';
        $mensagem['html']  .= '<meta http-equiv="content-type" content="text/html; charset=utf-8" style="box-sizing: border-box;">';
        $mensagem['html']  .= '<!--[if gtemso 9]><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->';
        $mensagem['html']  .= '<style type="text/css">table, td { border-collapse:collapse;mso-table-lspace:0pt;mso-table-rspace:0pt; }</style>';
        $mensagem['html']  .= '</head>';
        $mensagem['html']  .= '<body style="pointer-events:none; box-sizing: border-box; background-color: #e6ecf4; padding: 0; margin: 0">';
        $mensagem['html']  .= '<center style="box-sizing: border-box; width: 100%; table-layout: fixed; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%;">';
        $mensagem['html']  .= '<table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; background: #d9e0e8; width: 100%;">';
        $mensagem['html']  .= '<tbody><tr style="box-sizing: border-box;"><td width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; text-align: left; padding-top: 30px;">';
        $mensagem['html']  .= '<table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; background: #e6ecf4; width: 600px;">';
        $mensagem['html']  .= '<tbody><tr style="box-sizing: border-box;">';
        $mensagem['html']  .= '<td width="600" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 600px; text-align: left;">';
        $mensagem['html']  .= '<div style="box-sizing: border-box; width: 600px; min-width: 600px; max-width: 600px; margin: 0 auto;"><table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 600px; max-width: 600px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<td style="width: 600px; max-width: 600px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; padding-bottom: 0px;">';
        $mensagem['html']  .= '<table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 600px; max-width: 600px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<td style="width: 600px; max-width: 600px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; background-color:; padding-left:20px;  padding-right:20px;  padding-top:0px;  padding-bottom:0px;">';
        $mensagem['html']  .= '<table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 560px; max-width: 560px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box; border: 0;"><td style="width: 560px; max-width: 560px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; " valign="top"><div class="bloco-editor-imagem" data-cin-width="" style="box-sizing: border-box; text-align: center; font-family: Arial; padding: 0; max-width: 560px; width: 560px; margin: 0; margin-bottom: 0px;">';
        $mensagem['html']  .= '<table border="0" cellpadding="0" cellspacing="0" style="background-color: ; box-sizing: border-box; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-collapse: collapse; margin: 0; width: 560px; max-width: 560px;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box;">';
        $mensagem['html']  .= '<td style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; text-align: center; font-family: Arial; padding-right: 10px; padding-left: 10px; padding-bottom: 10px; padding-top: 10px; margin-bottom: 0px; max-width: 560px; width: 560px; margin: 0; font-size: 10.5pt;"><img src="cid:logo.png"></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table><table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;">';
        $mensagem['html']  .= '<tbody><tr style="box-sizing: border-box;">';
        $mensagem['html']  .= '<td width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; text-align: left; padding-top: 0px;">';
        $mensagem['html']  .= '<table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; background: #d9e0e8; width: 600px; margin-bottom:30px">';
        $mensagem['html']  .= '<tbody><tr style="box-sizing: border-box;">';
        $mensagem['html']  .= '<td width="600" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 600px; text-align: left;">';
        $mensagem['html']  .= '<div style="box-sizing: border-box; width: 600px; min-width: 600px; max-width: 600px; margin: 0 auto;"><table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 600px; max-width: 600px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<td style="width: 600px; max-width: 600px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; padding-bottom: 0px;">';
        $mensagem['html']  .= '<table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 600px; max-width: 600px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<td style="width: 600px; max-width: 600px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; background-color:#ffffff; padding-left:20px;  padding-right:20px;  padding-top:0px;  padding-bottom:0px;">';
        $mensagem['html']  .= '    <table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 560px; max-width: 560px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '    <tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '    <tr style="box-sizing: border-box; border: 0;"><td style="width: 560px; max-width: 560px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; " valign="top">';
        $mensagem['html']  .= '<div class="bloco-editor-texto" data-cin-width="" style="box-sizing: border-box; text-align: center; font-family: Arial; padding: 0; max-width: 560px; width: 560px; margin: 0; margin-bottom: 0px;">';
        $mensagem['html']  .= '    <table border="0" cellpadding="0" cellspacing="0" style="background-color: ; box-sizing: border-box; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-collapse: collapse; margin: 0; width: 560px; max-width: 560px;">';
        $mensagem['html']  .= '        <tbody style="box-sizing: border-box;">';
        $mensagem['html']  .= '            <tr style="box-sizing: border-box;">';
        $mensagem['html']  .= '               <td style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; text-align: left; font-family: Arial; padding-right: 10px; padding-left: 10px; padding-bottom: 10px; padding-top: 10px; margin-bottom: 0px; max-width: 560px; width: 560px; margin: 0; font-size: 10.5pt;">';
        $mensagem['html']  .= '<p><h3>Olá, ' . $usuario . '</h3>';
        $mensagem['html']  .= '<p>Seja bem vindo a Final Fantasy Crystal!</p>';
        $mensagem['html']  .= '<p>Seu cadastro já está feito, porém ainda temos um último passo, ok?</p>';
        $mensagem['html']  .= '<p>É bem fácil! Basta você clicar no link abaixo:</p>';
        $mensagem['html']  .= '<p><a href="https://www.ffcrystal.com/ativar/' . $usuario . '/' . $key . '/">https://www.ffcrystal.com/ativar/' . $usuario . '/' . $key . '/</a></p>';
        $mensagem['html']  .= '<p>Caso prefira, você pode informar o seu código no campo solicitado. <br>';
        $mensagem['html']  .= 'Seu código de ativação é:<br></p>';
        $mensagem['html']  .= '<p><h3>' . $key . '</h3><br></p>';
        $mensagem['html']  .= '<p>Esperamos você na nossa comunidade.<br>';
        $mensagem['html']  .= 'Atenciosamente,<br>Equipe Final Fantasy Crystal</p>';
        $mensagem['html']  .= '<p>Final Fantasy Crystal <br><a href=\"https://www.ffcrystal.com/\">https://www.ffcrystal.com/</a>';
        $mensagem['html']  .= '</p></div></p>        ';
        $mensagem['html']  .= '                </td>';
        $mensagem['html']  .= '            </tr>';
        $mensagem['html']  .= '        </tbody>';
        $mensagem['html']  .= '    </table>';
        $mensagem['html']  .= '</div>';
        $mensagem['html']  .= '</td></tr></tbody></table></td></tr></tbody></table></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table></center>';
        $mensagem['html']  .= '</body></html>';

        //CONTEÚDO TEXTO PLANO
        $mensagem['texto']  = "Olá, " . $usuario . ",\n\n";
        $mensagem['texto'] .= "Seja bem vindo a Final Fantasy Crystal!\n\n";
        $mensagem['texto'] .= "Seu cadastro já está feito, porém ainda temos um último passo, ok?\n\n";
        $mensagem['texto'] .= "É bem fácil! Basta você clicar no link abaixo:\n\n";
        $mensagem['texto'] .= "https://www.ffcrystal.com/ativar/" . $usuario . "/" . $key . "\n\n";
        $mensagem['texto'] .= "\n\n";
        $mensagem['texto'] .= "Esperamos você na nossa comunidade!\n\n";
        $mensagem['texto'] .= "Atenciosamente,<br>Equipe Final Fantasy Crystal\n\n";

        $mensagem['assunto'] = 'Seja Bem Vindo a Final Fantasy Crystal!';

        return $this->email($mensagem, $usuario, $email);
    }

    public function reenviarLinkAcesso($key, $usuario, $email){
        //CONTEÚDO HTML
        $mensagem['html']  = "<div style=\"background-color:#f8f8f8; padding-left:35px; border:1px solid #f0f0f0; padding-right:35px;  padding-top:25px;  padding-bottom:25px \"><img src=\"cid:logo.png\"><br><h3>Olá, " . $usuario . "</h3>";
        $mensagem['html'] .= "<p>Você solicitou o reenvio do link de ativação da sua conta na Final Fantasy Crystal.</p>";
        $mensagem['html'] .= "<p>Pois bem, aqui está o seu link. Agora basta você ativar a sua conta.</p>";
        $mensagem['html'] .= "<p>É bem fácil! Basta você clicar no link abaixo:</p>";
        $mensagem['html'] .= "<p><a href=\"https://www.ffcrystal.com/ativar/" . $usuario . "/" . $key . "\">https://www.ffcrystal.com/ativar/" . $usuario . "/" . $key . "</a></p>";
        $mensagem['html'] .= "<p>Esperamos você na nossa comunidade!<br>";
        $mensagem['html'] .= "Atenciosamente,<br>Marcelo Hillesheim</p>";
        $mensagem['html'] .= "<p>Final Fantasy Crystal - <a href=\"https://www.ffcrystal.com/\">https://www.ffcrystal.com/</a></p></div>";

        //CONTEÚDO TEXTO PLANO
        $mensagem['texto']  = "Olá, " . $usuario . ",\n\n";
        $mensagem['texto'] .= "Você solicitou o reenvio do link de ativação da sua conta na Final Fantasy Crystal.\n\n";
        $mensagem['texto'] .= "Pois bem, aqui está o seu link. Agora basta você ativar a sua conta.\n\n";
        $mensagem['texto'] .= "É bem fácil! Basta você clicar no link abaixo:\n\n";
        $mensagem['texto'] .= "https://www.ffcrystal.com/ativar/" . $usuario . "/" . $key . "\n\n";
        $mensagem['texto'] .= "\n\n";
        $mensagem['texto'] .= "Esperamos você na nossa comunidade!\n\n";
        $mensagem['texto'] .= "Atenciosamente,<br>Equipe Final Fantasy Crystal\n\n";

        $mensagem['assunto'] = 'Final Fantasy Crystal - Reenvio de Link de Ativação da Conta';

        return $this->email($mensagem, $usuario, $email);
    }

    public function recuperarSenha($key, $usuario, $email){
        $mensagem['html']  = '<html style="box-sizing: border-box;"><head style="box-sizing: border-box;">';
        $mensagem['html']  .= '<meta http-equiv="content-type" content="text/html; charset=utf-8" style="box-sizing: border-box;">';
        $mensagem['html']  .= '<!--[if gtemso 9]><xml><o:OfficeDocumentSettings><o:AllowPNG/><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->';
        $mensagem['html']  .= '<style type="text/css">table, td { border-collapse:collapse;mso-table-lspace:0pt;mso-table-rspace:0pt; }</style>';
        $mensagem['html']  .= '</head>';
        $mensagem['html']  .= '<body style="pointer-events:none; box-sizing: border-box; background-color: #e6ecf4; padding: 0; margin: 0">';
        $mensagem['html']  .= '<center style="box-sizing: border-box; width: 100%; table-layout: fixed; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%;">';
        $mensagem['html']  .= '<table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; background: #d9e0e8; width: 100%;">';
        $mensagem['html']  .= '<tbody><tr style="box-sizing: border-box;"><td width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; text-align: left; padding-top: 30px;">';
        $mensagem['html']  .= '<table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; background: #e6ecf4; width: 600px;">';
        $mensagem['html']  .= '<tbody><tr style="box-sizing: border-box;">';
        $mensagem['html']  .= '<td width="600" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 600px; text-align: left;">';
        $mensagem['html']  .= '<div style="box-sizing: border-box; width: 600px; min-width: 600px; max-width: 600px; margin: 0 auto;"><table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 600px; max-width: 600px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<td style="width: 600px; max-width: 600px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; padding-bottom: 0px;">';
        $mensagem['html']  .= '<table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 600px; max-width: 600px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<td style="width: 600px; max-width: 600px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; background-color:; padding-left:20px;  padding-right:20px;  padding-top:0px;  padding-bottom:0px;">';
        $mensagem['html']  .= '<table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 560px; max-width: 560px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box; border: 0;"><td style="width: 560px; max-width: 560px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; " valign="top"><div class="bloco-editor-imagem" data-cin-width="" style="box-sizing: border-box; text-align: center; font-family: Arial; padding: 0; max-width: 560px; width: 560px; margin: 0; margin-bottom: 0px;">';
        $mensagem['html']  .= '<table border="0" cellpadding="0" cellspacing="0" style="background-color: ; box-sizing: border-box; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-collapse: collapse; margin: 0; width: 560px; max-width: 560px;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box;">';
        $mensagem['html']  .= '<td style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; text-align: center; font-family: Arial; padding-right: 10px; padding-left: 10px; padding-bottom: 10px; padding-top: 10px; margin-bottom: 0px; max-width: 560px; width: 560px; margin: 0; font-size: 10.5pt;"><img src="cid:logo.png"></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table><table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;">';
        $mensagem['html']  .= '<tbody><tr style="box-sizing: border-box;">';
        $mensagem['html']  .= '<td width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%; text-align: left; padding-top: 0px;">';
        $mensagem['html']  .= '<table align="center" border="0" cellpadding="0" cellspacing="0" width="600" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; background: #d9e0e8; width: 600px; margin-bottom:30px">';
        $mensagem['html']  .= '<tbody><tr style="box-sizing: border-box;">';
        $mensagem['html']  .= '<td width="600" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 600px; text-align: left;">';
        $mensagem['html']  .= '<div style="box-sizing: border-box; width: 600px; min-width: 600px; max-width: 600px; margin: 0 auto;"><table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 600px; max-width: 600px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<td style="width: 600px; max-width: 600px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; padding-bottom: 0px;">';
        $mensagem['html']  .= '<table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 600px; max-width: 600px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '<tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<tr style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '<td style="width: 600px; max-width: 600px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; background-color:#ffffff; padding-left:20px;  padding-right:20px;  padding-top:0px;  padding-bottom:0px;">';
        $mensagem['html']  .= '    <table align="center" cellpadding="0" cellspacing="0" style="box-sizing: border-box;  width: 560px; max-width: 560px; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border: 0;">';
        $mensagem['html']  .= '    <tbody style="box-sizing: border-box; border: 0;">';
        $mensagem['html']  .= '    <tr style="box-sizing: border-box; border: 0;"><td style="width: 560px; max-width: 560px; box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; font-size: 14px; border: 0; " valign="top">';
        $mensagem['html']  .= '<div class="bloco-editor-texto" data-cin-width="" style="box-sizing: border-box; text-align: center; font-family: Arial; padding: 0; max-width: 560px; width: 560px; margin: 0; margin-bottom: 0px;">';
        $mensagem['html']  .= '    <table border="0" cellpadding="0" cellspacing="0" style="background-color: ; box-sizing: border-box; mso-table-lspace: 0pt; mso-table-rspace: 0pt; border-collapse: collapse; margin: 0; width: 560px; max-width: 560px;">';
        $mensagem['html']  .= '        <tbody style="box-sizing: border-box;">';
        $mensagem['html']  .= '            <tr style="box-sizing: border-box;">';
        $mensagem['html']  .= '               <td style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; text-align: left; font-family: Arial; padding-right: 10px; padding-left: 10px; padding-bottom: 10px; padding-top: 10px; margin-bottom: 0px; max-width: 560px; width: 560px; margin: 0; font-size: 10.5pt;">';
        $mensagem['html']  .= "<div><h3>Olá, " . trim($usuario) . "</h3>";
        $mensagem['html']  .= "<p>Você solicitou a recuperação de acesso da sua conta.</p>";
        $mensagem['html']  .= "<p>Para alterar sua senha, acesse o link abaixo e redefina a sua senha..</p>";
        $mensagem['html']  .= "<p><a href=\"https://www.ffcrystal.com/login/recuperar/" . $key . "/\">https://www.ffcrystal.com/login/recuperar/" . $key . "/</a></p>";
        $mensagem['html']  .= "<p>Lembre-se, este link funcionará por somente 24 horas. Após esse tempo, será necessário requisitar novamente a recuperação da senha!</p>";
        $mensagem['html']  .= "<p>Atenciosamente,<br>Marcelo Hillesheim</p>";
        $mensagem['html']  .= "<p>Final Fantasy Crystal - <a href=\"https://www.ffcrystal.com/\">https://www.ffcrystal.com/</a></p></div>";
        $mensagem['html']  .= '                </td>';
        $mensagem['html']  .= '            </tr>';
        $mensagem['html']  .= '        </tbody>';
        $mensagem['html']  .= '    </table>';
        $mensagem['html']  .= '</div>';
        $mensagem['html']  .= '</td></tr></tbody></table></td></tr></tbody></table></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table></center>';
        $mensagem['html']  .= '</body></html>';
        // echo $mensagem['html']; die();
        //CONTEÚDO HTML

        //CONTEÚDO TEXTO PLANO
        $mensagem['texto']  = "Olá, " . $usuario . ",\n\n";
        $mensagem['texto'] .= "Para redefinir sua senha, clique no link abaixo.\n\n";
        $mensagem['texto'] .= "https://www.ffcrystal.com/login/recuperar/" . $key . "\n\n";
        $mensagem['texto'] .= "\n\n";
        $mensagem['texto'] .= "Lembre-se, este link funcionará por somente 24 horas. Após esse tempo, será necessário requisitar novamente a recuperação da senha!\n\n";
        $mensagem['texto'] .= "Esperamos você na nossa comunidade!\n\n";
        $mensagem['texto'] .= "Atenciosamente,<br>Equipe Final Fantasy Crystal\n\n";

        $mensagem['assunto'] = 'Recuperar senha na Final Fantasy Crystal!';

        return $this->email($mensagem, $usuario, $email);
    }

    private function email($mensagem, $usuario, $email){
        $config = $this->config();
        $mail   = new PHPMailer(true);

        try {
            //Server settings
            //$mail->SMTPDebug = 2;                               // Enable verbose debug output
            $mail->isSMTP();                                      // Set mailer to use SMTP
            $mail->Host       = $config['host'];                  // Specify main and backup SMTP servers
            $mail->SMTPAuth   = $config['SMTPAuth'];              // Enable SMTP authentication
            $mail->Username   = $config['Username'];              // SMTP username
            $mail->Password   = $config['Password'];              // SMTP password
            $mail->SMTPSecure = $config['SMTPSecure'];            // Enable TLS encryption, `ssl` also accepted
            $mail->Port       = $config['Port'];                  // TCP port to connect to
            $mail->CharSet    = 'UTF-8';
            //Recipients
            $mail->setFrom('naoresponda@ffcrystal.com', 'Final Fantasy Crystal - Não Responda');
            $mail->addAddress(trim($email), trim($usuario));     // Add a recipient
            $mail->addReplyTo('naoresponda@ffcrystal.com', 'Final Fantasy Crystal - Não Responda');
            //$mail->addCC('cc@example.com');
            $mail->addBCC('celohill@gmail.com');

            //Attachments
            $mail->addAttachment('resources/images/logo-rodape.png', 'logo.png');         // Add attachments
            //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name


            $mail->isHTML(true);                                 
            $mail->Subject = $mensagem['assunto'];
            $mail->Body    = $mensagem['html'];
            $mail->AltBody = $mensagem['texto'];

            $mail->send();
        }catch (Exception $e) {
            echo 'O envio da mensagem falhou. Erro do Mailer: ', $mail->ErrorInfo;
        }
    }
}