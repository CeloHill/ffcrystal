<?php
namespace App\Controllers;

use App\Init\Init;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use App\SendList;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

class EmailController extends Init
{

    private function config(){
        $retorno['host']       = 'smtp.hostinger.com';
        $retorno['SMTPAuth']   = true;
        $retorno['Username']   = 'naoresponda@savecrystal.com.br';
        $retorno['Password']   = 'AJKSHGFK98571kjashfa$%';
        $retorno['SMTPSecure'] = 'tls';
        $retorno['Port']       = 587;

        return $retorno;
    }
    
    public function cadastro($key, $user_id, $usuario, $email){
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
        $mensagem['html']  .= '<td style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; text-align: center; font-family: Arial; padding-right: 10px; padding-left: 10px; padding-bottom: 10px; padding-top: 10px; margin-bottom: 0px; max-width: 560px; width: 560px; margin: 0; font-size: 10.5pt;"><img width="160px" src="cid:logo.png"></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table><table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;">';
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
        $mensagem['html']  .= '<p>Seja bem vindo a Save Crystal!</p>';
        $mensagem['html']  .= '<p>Seu cadastro já está feito, porém ainda temos um último passo, ok?</p>';
        $mensagem['html']  .= '<p>É bem fácil! Basta você clicar no link abaixo:</p>';
        $mensagem['html']  .= '<p><a href="https://www.savecrystal.com.br/ativar/' . $usuario . '/' . $key . '/">https://www.savecrystal.com.br/ativar/' . $usuario . '/' . $key . '/</a></p>';
        $mensagem['html']  .= '<p>Caso prefira, você pode informar o seu código no campo solicitado. <br>';
        $mensagem['html']  .= 'Seu código de ativação é:<br></p>';
        $mensagem['html']  .= '<p><h3>' . $key . '</h3><br></p>';
        $mensagem['html']  .= '<p>Esperamos você na nossa comunidade.<br>';
        $mensagem['html']  .= 'Atenciosamente,<br>Equipe Save Crystal</p>';
        $mensagem['html']  .= '<p>Save Crystal <br><a href=\"https://www.savecrystal.com.br/\">https://www.savecrystal.com.br/</a>';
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
        $mensagem['texto'] .= "Seja bem vindo a Save Crystal!\n\n";
        $mensagem['texto'] .= "Seu cadastro já está feito, porém ainda temos um último passo, ok?\n\n";
        $mensagem['texto'] .= "É bem fácil! Basta você clicar no link abaixo:\n\n";
        $mensagem['texto'] .= "https://www.savecrystal.com.br/ativar/" . $usuario . "/" . $key . "\n\n";
        $mensagem['texto'] .= "\n\n";
        $mensagem['texto'] .= "Esperamos você na nossa comunidade!\n\n";
        $mensagem['texto'] .= "Atenciosamente,<br>Equipe Save Crystal\n\n";

        $mensagem['assunto'] = 'Seja Bem Vindo a Save Crystal!';

        return $this->addToList($mensagem, $user_id, $email);
        // return $this->email($mensagem, $usuario, $email);
    }

    public function reenviarLinkAcesso($key, $user_id, $usuario, $email){
        //CONTEÚDO HTML
        $mensagem['html']  = "<div style=\"background-color:#f8f8f8; padding-left:35px; border:1px solid #f0f0f0; padding-right:35px;  padding-top:25px;  padding-bottom:25px \"><img width=\"160px\" src=\"cid:logo.png\"><br><h3>Olá, " . $usuario . "</h3>";
        $mensagem['html'] .= "<p>Você solicitou o reenvio do link de ativação da sua conta na Save Crystal.</p>";
        $mensagem['html'] .= "<p>Pois bem, aqui está o seu link. Agora basta você ativar a sua conta.</p>";
        $mensagem['html'] .= "<p>É bem fácil! Basta você clicar no link abaixo:</p>";
        $mensagem['html'] .= "<p><a href=\"https://www.savecrystal.com.br/ativar/" . $usuario . "/" . $key . "\">https://www.savecrystal.com.br/ativar/" . $usuario . "/" . $key . "</a></p>";
        $mensagem['html'] .= "<p>Esperamos você na nossa comunidade!<br>";
        $mensagem['html'] .= "Atenciosamente,<br>Marcelo Hillesheim</p>";
        $mensagem['html'] .= "<p>Save Crystal - <a href=\"https://www.savecrystal.com.br/\">https://www.savecrystal.com.br/</a></p></div>";

        //CONTEÚDO TEXTO PLANO
        $mensagem['texto']  = "Olá, " . $usuario . ",\n\n";
        $mensagem['texto'] .= "Você solicitou o reenvio do link de ativação da sua conta na Save Crystal.\n\n";
        $mensagem['texto'] .= "Pois bem, aqui está o seu link. Agora basta você ativar a sua conta.\n\n";
        $mensagem['texto'] .= "É bem fácil! Basta você clicar no link abaixo:\n\n";
        $mensagem['texto'] .= "https://www.savecrystal.com.br/ativar/" . $usuario . "/" . $key . "\n\n";
        $mensagem['texto'] .= "\n\n";
        $mensagem['texto'] .= "Esperamos você na nossa comunidade!\n\n";
        $mensagem['texto'] .= "Atenciosamente,<br>Equipe Save Crystal\n\n";

        $mensagem['assunto'] = 'Save Crystal - Reenvio de Link de Ativação da Conta';

        return $this->addToList($mensagem, $user_id, $email);
    }

    public function recuperarSenha($key, $user_id, $usuario, $email){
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
        $mensagem['html']  .= '<td style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; text-align: center; font-family: Arial; padding-right: 10px; padding-left: 10px; padding-bottom: 10px; padding-top: 10px; margin-bottom: 0px; max-width: 560px; width: 560px; margin: 0; font-size: 10.5pt;"><img width="160px" src="cid:logo.png"></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table><table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;">';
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
        $mensagem['html']  .= "<p><a href=\"https://www.savecrystal.com.br/login/recuperar/" . $key . "/\">https://www.savecrystal.com.br/login/recuperar/" . $key . "/</a></p>";
        $mensagem['html']  .= "<p>Este link funcionará por somente 24 horas. Após esse tempo, será necessário requisitar novamente a recuperação da senha!</p>";
        $mensagem['html']  .= "<p>Atenciosamente,<br>Marcelo Hillesheim</p>";
        $mensagem['html']  .= "<p>Save Crystal - <a href=\"https://www.savecrystal.com.br/\">https://www.savecrystal.com.br/</a></p></div>";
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
        $mensagem['texto'] .= "https://www.savecrystal.com.br/login/recuperar/" . $key . "\n\n";
        $mensagem['texto'] .= "\n\n";
        $mensagem['texto'] .= "Lembre-se, este link funcionará por somente 24 horas. Após esse tempo, será necessário requisitar novamente a recuperação da senha!\n\n";
        $mensagem['texto'] .= "Esperamos você na nossa comunidade!\n\n";
        $mensagem['texto'] .= "Atenciosamente,<br>Equipe Save Crystal\n\n";

        $mensagem['assunto'] = 'Redefinição de senha na Save Crystal!';

        return $this->addToList($mensagem, $user_id, $email);
    }

    public function newCommentInWritersArticle($user_id, $usuario, $email, $article){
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
        $mensagem['html']  .= '<td style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; text-align: center; font-family: Arial; padding-right: 10px; padding-left: 10px; padding-bottom: 10px; padding-top: 10px; margin-bottom: 0px; max-width: 560px; width: 560px; margin: 0; font-size: 10.5pt;"><img width="160px" src="cid:logo.png"></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table><table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;">';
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
        $mensagem['html']  .= "<p>Um novo comentário foi feito na sua matéria <b><a href=\"" . $article['url'] . "\">" . $article['title'] . "</a></b></p>";
        $mensagem['html']  .= "<p>Responda ao comentário o quanto antes para manter a comunidade ativa. </p>";
        $mensagem['html']  .= "<p>Atenciosamente,<br>Marcelo Hillesheim</p>";
        $mensagem['html']  .= "<p>Save Crystal - <a href=\"https://www.savecrystal.com.br/\">https://www.savecrystal.com.br/</a></p></div>";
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
        $mensagem['texto'] .= "Um novo comentário foi feito na sua matéria {$article['title']} .\n\n";
        $mensagem['texto'] .= "Acesse a matéria através do link {$article['url']} .\n\n";
        $mensagem['texto'] .= "Responda ao comentário o quanto antes para manter a comunidade ativa.\n\n";
        $mensagem['texto'] .= "Atenciosamente,<br>Marcelo Hillesheim\n\n";

        $mensagem['assunto'] = "Novo comentário no artigo {$article['title']} - Save Crystal";

        return $this->addToList($mensagem, $user_id, $email);
    }

    public function newCommentInWritersReview($user_id, $usuario, $email, $article){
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
        $mensagem['html']  .= '<td style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; text-align: center; font-family: Arial; padding-right: 10px; padding-left: 10px; padding-bottom: 10px; padding-top: 10px; margin-bottom: 0px; max-width: 560px; width: 560px; margin: 0; font-size: 10.5pt;"><img width="160px" src="cid:logo.png"></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table><table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;">';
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
        $mensagem['html']  .= "<p>Um novo comentário foi feito na sua análise de <b><a href=\"" . $this->getSite('url') . "games/" . $article['url'] . "/analise/\">" . $article['title'] . "</a></b></p>";
        $mensagem['html']  .= "<p>Responda ao comentário o quanto antes para manter a comunidade ativa. </p>";
        $mensagem['html']  .= "<p>Atenciosamente,<br>Marcelo Hillesheim</p>";
        $mensagem['html']  .= "<p>Save Crystal - <a href=\"https://www.savecrystal.com.br/\">https://www.savecrystal.com.br/</a></p></div>";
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
        $mensagem['texto'] .= "Um novo comentário foi feito na sua matéria {$article['title']} .\n\n";
        $mensagem['texto'] .= "Acesse a matéria através do link " . $this->getSite('url') . "games/" . $article['url'] . "/analise/\n\n";
        $mensagem['texto'] .= "Responda ao comentário o quanto antes para manter a comunidade ativa.\n\n";
        $mensagem['texto'] .= "Atenciosamente,<br>Marcelo Hillesheim\n\n";

        $mensagem['assunto'] = "Novo comentário na analise de {$article['title']} - Save Crystal";

        return $this->addToList($mensagem, $user_id, $email);
    }

    public function newCommentInWritersGuidePage($user_id, $usuario, $email, $article){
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
        $mensagem['html']  .= '<td style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; text-align: center; font-family: Arial; padding-right: 10px; padding-left: 10px; padding-bottom: 10px; padding-top: 10px; margin-bottom: 0px; max-width: 560px; width: 560px; margin: 0; font-size: 10.5pt;"><img width="160px" src="cid:logo.png"></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table><table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;">';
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
        $mensagem['html']  .= "<p>Um novo comentário foi feito na sua página do guia de <b><a href=\"" . $this->getSite('url') . "games/" . $article['url'] . "/detonado/\">" . $article['title'] . "</a></b></p>";
        $mensagem['html']  .= "<p>Responda ao comentário o quanto antes para manter a comunidade ativa. </p>";
        $mensagem['html']  .= "<p>Atenciosamente,<br>Marcelo Hillesheim</p>";
        $mensagem['html']  .= "<p>Save Crystal - <a href=\"https://www.savecrystal.com.br/\">https://www.savecrystal.com.br/</a></p></div>";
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
        $mensagem['texto'] .= "Um novo comentário foi feito na sua página do guia de {$article['title']} .\n\n";
        $mensagem['texto'] .= "Acesse a matéria através do link " . $this->getSite('url') . "games/" . $article['url'] . "/detonado/\n\n";
        $mensagem['texto'] .= "Responda ao comentário o quanto antes para manter a comunidade ativa.\n\n";
        $mensagem['texto'] .= "Atenciosamente,<br>Marcelo Hillesheim\n\n";

        $mensagem['assunto'] = "Novo comentário na analise de {$article['title']} - Save Crystal";

        return $this->addToList($mensagem, $user_id, $email);
    }

    public function discountDetected($user_id, $usuario, $email){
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
        $mensagem['html']  .= '<td style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; text-align: center; font-family: Arial; padding-right: 10px; padding-left: 10px; padding-bottom: 10px; padding-top: 10px; margin-bottom: 0px; max-width: 560px; width: 560px; margin: 0; font-size: 10.5pt;"><img width="160px" src="cid:logo.png"></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table><table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;">';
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
        $mensagem['html']  .= "<p>Games da sua lista de desejos na Save Crystal entraram em promoção!</p>";
        $mensagem['html']  .= "<p>Para ter acesso a lista de todos os games em promoção, acesse: </p>";
        $mensagem['html']  .= "<p><a href=\"https://www.savecrystal.com.br/games/precos/\">https://www.savecrystal.com.br/games/precos/</a></p>";
        $mensagem['html']  .= "<p>Atenciosamente,<br>Marcelo Hillesheim</p>";
        $mensagem['html']  .= "<p>Save Crystal - <a href=\"https://www.savecrystal.com.br/\">https://www.savecrystal.com.br/</a></p></div>";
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
        $mensagem['texto'] .= "Games da sua lista de desejos na Save Crystal entraram em promoção!.\n\n";
        $mensagem['texto'] .= "Para ter acesso a lista de todos os games em promoção, acesse:\n\n";
        $mensagem['texto'] .= "https://www.savecrystal.com.br/games/precos/\n\n";
        $mensagem['texto'] .= "\n\n";
        $mensagem['texto'] .= "Lembre-se, este link funcionará por somente 24 horas. Após esse tempo, será necessário requisitar novamente a recuperação da senha!\n\n";
        $mensagem['texto'] .= "Esperamos você na nossa comunidade!\n\n";
        $mensagem['texto'] .= "Atenciosamente,<br>Marcelo Hillesheim\n\n";

        $mensagem['assunto'] = 'Games da sua lista de desejos entraram em promoção! - Save Crystal';

        return $this->addToList($mensagem, $user_id, $email);
    }

    public function followingUser($user_id, $usuario, $email, $follower, $followerUser){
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
        $mensagem['html']  .= '<td style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; text-align: center; font-family: Arial; padding-right: 10px; padding-left: 10px; padding-bottom: 10px; padding-top: 10px; margin-bottom: 0px; max-width: 560px; width: 560px; margin: 0; font-size: 10.5pt;"><img width="160px" src="cid:logo.png"></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table></td></tr></tbody></table></div></td></tr></tbody></table></td></tr></tbody></table><table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="box-sizing: border-box; border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; width: 100%;">';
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
        $mensagem['html']  .= "<p>O usuário <a href=\"https://www.savecrystal.com.br/membros/{$followerUser}/\">{$follower}</a> começou a seguir você na Save Crystal.</p>";
        $mensagem['html']  .= "<p>Amplie seu grupo de amigos e comece a seguir {$follower} de volta também! </p>";
        $mensagem['html']  .= "<p>Atenciosamente,<br>Marcelo Hillesheim</p>";
        $mensagem['html']  .= "<p>Save Crystal - <a href=\"https://www.savecrystal.com.br/\">https://www.savecrystal.com.br/</a></p></div>";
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
        $mensagem['texto'] .= "O usuário <a href=\"\">{$follower}</a> começou a seguir você na Save Crystal.\n\n";
        $mensagem['texto'] .= "Amplie seu grupo de amigos e comece a seguir {$follower} de volta também! Acesse o perfil dele:\n\n";
        $mensagem['texto'] .= "https://www.savecrystal.com.br/membros/{$followerUser}/\n\n";
        $mensagem['texto'] .= "\n\n";
        $mensagem['texto'] .= "Atenciosamente,<br>Marcelo Hillesheim\n\n";

        $mensagem['assunto'] = "{$follower} começou a seguir você - Save Crystal";

        return $this->addToList($mensagem, $user_id, $email);
    }

    private function addToList($mensagem, $usuario, $email) 
    {
        $data['users_id'] = $usuario;
        $data['email'] = $email;
        $data['subject'] = $mensagem['assunto'];
        $data['body'] = $mensagem['html'];
        $data['text'] = $mensagem['texto'];
        $post = json_encode($data);

        $addToList = $this->nibelAPI('sendList/add', 'POST', $post);
        return $addToList;
    }

    public function executeEmailList()
    {
        $q = new SendList();
        $list  = $q->queue();

        foreach($list as $email) {
            $status = $this->email2($email['body'], $email['text'], $email['subject'], $email['username'], $email['email']);
            $q->updateStatus($email['id'], $status);
        }
    }

    private function email2($bodyHtml, $bodyText, $subject,  $usuario, $email)
    {
        $config = $this->config();
        $mail   = new PHPMailer(true);
        $status = 0;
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
            $mail->setFrom('naoresponda@savecrystal.com.br', 'Save Crystal - Não Responda');
            $mail->addAddress(trim($email), trim($usuario));     // Add a recipient
            $mail->addReplyTo('naoresponda@savecrystal.com.br', 'Save Crystal - Não Responda');
            //$mail->addCC('cc@example.com');
            $mail->addBCC('celohill@gmail.com');

            //Attachments
            $mail->addAttachment('resources/images/mobile-logo-3.png', 'logo.png');         // Add attachments
            //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name


            $mail->isHTML(true);                                 
            $mail->Subject = $subject;
            $mail->Body    = $bodyHtml;
            $mail->AltBody = $bodyText;

            $mail->send();
            $status = 3;
        }catch (Exception $e) {
            echo 'O envio da mensagem falhou. Erro do Mailer: ', $mail->ErrorInfo;
            $status = 4;
        }

        return $status;
    }

    private function email($mensagem, $usuario, $email)
    {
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
            $mail->setFrom('naoresponda@savecrystal.com.br', 'Save Crystal - Não Responda');
            $mail->addAddress(trim($email), trim($usuario));     // Add a recipient
            $mail->addReplyTo('naoresponda@savecrystal.com.br', 'Save Crystal - Não Responda');
            //$mail->addCC('cc@example.com');
            $mail->addBCC('celohill@gmail.com');

            //Attachments
            $mail->addAttachment('resources/images/mobile-logo-3.png', 'logo.png');         // Add attachments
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