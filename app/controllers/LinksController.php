<?php
namespace App\Controllers;

use App\Init\Init;
use App\Links;
use App\Files;

class LinksController extends Init
{

    public function external($key)
    {
      $this->setSite('titulo', 'Final Fantasy Crystal - Redirecionando você...');
      $this->setSite('descricao', 'Nosso novo e inovador sistema de fóruns onde as pessoas podem conversar sobre vários assuntos');
      $this->setSite('keywords', 'final fantasy, JRPG, games, conversa, grupo');

      $links = new Links();
      $link = $links->getByAccessKey($key);

      if(isset($link)){
        $links->updateClick($link['id']);
        header("Location: " . $link['link']);
      }else{
        header("Location: " . $this->getSite('url'));
      }

      exit();
    }


}