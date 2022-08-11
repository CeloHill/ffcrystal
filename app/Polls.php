<?php

namespace App;

use App\Init\Init;

class Polls extends Init{


    public function vote($poll, $vote, $ip = null)
    {
      $sql = "INSERT INTO `polls_answers`(`users_id`,`polls_id`, `polls_options_id`, `created_at`) VALUES (?, ?, ?, NOW())";
      $insert  = $this->Db()->prepare($sql);
      if($insert->execute([((isset($_SESSION['users_id'])) ? $_SESSION['users_id'] : null), $poll, $vote])){
          return true;
      }else{
          return false;
      }
    }

    public function getLastPoll()
    {
      $_sql    = "SELECT p.* 
                  FROM polls p
                  WHERE start_at <= CURRENT_TIMESTAMP
                  AND end_at >= CURRENT_TIMESTAMP
                  ORDER BY id DESC 
                  LIMIT 0, 1";

      $sql     = $this->Db()->query($_sql);
      $retorno = $sql->fetchAll(\PDO::FETCH_ASSOC);
      return (isset($retorno[0]) ? $retorno[0] : null);

    }

    public function getPoll($poll)
    {
      $_sql    = "SELECT p.* 
                  FROM polls p
                  WHERE id = $poll
                  ORDER BY id DESC 
                  LIMIT 0, 1";

      $sql     = $this->Db()->query($_sql);
      $retorno = $sql->fetchAll(\PDO::FETCH_ASSOC);
      return (isset($retorno) ? $retorno[0] : null);

    }

    public function getTotalByOption($poll, $option)
    {
      $_sql    = "SELECT COUNT(id) as total
                  FROM polls_answers p
                  WHERE polls_id = $poll
                  AND polls_options_id = $option";

      $sql     = $this->Db()->query($_sql);
      $retorno = $sql->fetchAll(\PDO::FETCH_ASSOC);
      return (isset($retorno) ? $retorno[0] : 0);   
    }

    public function getTotal($poll)
    {
      $_sql    = "SELECT COUNT(id)  as total
                  FROM polls_answers p
                  WHERE polls_id = $poll";

      $sql     = $this->Db()->query($_sql);
      $retorno = $sql->fetchAll(\PDO::FETCH_ASSOC);
      return (isset($retorno) ? $retorno[0] : 0);    
    }

    public function getAnswers($poll)
    {
      $_sql    = "SELECT p.* 
                  FROM polls_options p
                  WHERE polls_id = $poll
                  ORDER BY `order` ASC";

      $sql     = $this->Db()->query($_sql);
      $retorno = $sql->fetchAll(\PDO::FETCH_ASSOC);
      return $retorno;
    }
}
