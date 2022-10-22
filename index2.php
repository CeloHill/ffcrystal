<?php

////////////////////////////////////////////////////////////////
//  NIBEL
//  Index Page
////////////////////////////////////////////////////////////////
require 'app/init/starter.php';
use App\controllers\PrincipalController as Principal;
print_r($_SERVER); die();

// $teste = $app->Db()->query("SELECT * FROM games");
// while($_teste = $teste->Fetch()){
//     echo $_teste['title'] . '<br>';
// }
// $app->setSite('titulo', 'Meu Cu, gata!');
$principal = new Principal();
$body = $principal->index();
$app->setSite('titulo', 'Save Crystal');
$app->setSite('descricao', 'Site não oficial de Final Fantasy. Guia completo para suas aventuras nessa série incrível!');
$app->setSite('keywords', 'final fantasy, guides, square enix, final fantasy series, final fantasy vii, final fantasy viii remake');
$app->setSite('share_img', 'https://www.savecrystal.com/resources/images/logo.png');


echo $app->corpo(compact('body'));
// $app->parse();