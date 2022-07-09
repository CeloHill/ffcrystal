<?php

namespace App;

use App\Init\Init;

class Links extends Init{

    private $table = 'links';

    public function add($link, $file, $access_key, $title, $description, $tipo, $external_key, $json)
    {
      $sql = "INSERT INTO `links`( `users_id`, `image`, `access_key`, `link`, `title`, `description`, `clicks`, `tipo`, `external_key`, `mentions`, `json`, `banned`, `created_at`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, NOW())";
      $insert  = $this->Db()->prepare($sql);
      if($insert->execute([$_SESSION['users_id'], $file, $access_key, $link, $title, $description, 0, $tipo, $external_key, 1, $json])){
          return true;
      }else{
          return false;
      }
    }

    public function get($link)
    {
      $sql = "SELECT l.*, CONCAT('" . $this->getSite('url') . "', f.folder, f.title) as image_url
                FROM links l
                LEFT JOIN files as f ON l.image = f.id
                WHERE link LIKE '$link'";

      $registros  = $this->Db()->query($sql);

      $retorno = $registros->fetchAll(\PDO::FETCH_ASSOC);
      return (isset($retorno[0]) ? $retorno[0] : '');
    }

    public function getByAccessKey($key)
    {
      $sql = "SELECT *
                FROM links
                WHERE access_key LIKE '$key'";

      $registros  = $this->Db()->query($sql);

      $retorno = $registros->fetchAll(\PDO::FETCH_ASSOC);
      return (isset($retorno[0]) ? $retorno[0] : null);
    }

    public function updateClick($id) 
    {
      $sql = "UPDATE `links` SET clicks = (@cur_value := clicks) + 1 WHERE id = $id";
      $insert  = $this->Db()->prepare($sql);
      if($insert->execute()){
          return true;
      }else{
          return false;
      }
    }

    public function getLastLink()
    {
      $sql = "SELECT *
                FROM links
                ORDER BY id DESC";

      $registros  = $this->Db()->query($sql);

      $retorno = $registros->fetchAll(\PDO::FETCH_ASSOC);
      return (isset($retorno[0]) ? $retorno[0] : null);
    }

  }
