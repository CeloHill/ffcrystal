<?php

////////////////////////////////////////////////////////////////
//  NIBEL
//  Index Page
////////////////////////////////////////////////////////////////
require 'app/init/starter.php';
use App\controllers\PrincipalController as Principal;

// $teste = $app->Db()->query("SELECT * FROM games");
// while($_teste = $teste->Fetch()){
//     echo $_teste['title'] . '<br>';
// }
// $app->setSite('titulo', 'Meu Cu, gata!');
function redirectToCrystal()
{
    $server = $_SERVER;
    if($server['HTTP_HOST'] !== 'localhost' && ($server['SERVER_NAME'] === 'www.ffcrystal.com' || $server['SERVER_NAME'] === 'ffcrystal.com' || $server['SERVER_NAME'] === 'savecrystal.com.br')){
        $redirectTo = 'https://www.savecrystal.com.br' . $server['REQUEST_URI'];
        header("Location: " . $redirectTo);
        exit();
    }
}
redirectToCrystal();

$principal = new Principal();
$body = $principal->index();

$app->setSite('titulo', 'Save Crystal');
$app->setSite('descricao', 'Site não oficial de Final Fantasy. Guia completo para suas aventuras nessa série incrível!');
$app->setSite('keywords', 'final fantasy, guides, square enix, final fantasy series, final fantasy vii, final fantasy viii remake');
$app->setSite('share_img', 'https://www.savecrystal.com/resources/images/logo.png');

echo $app->corpo(compact('body'));
// $app->parse();