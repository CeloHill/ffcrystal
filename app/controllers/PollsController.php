<?php
namespace App\Controllers;

use App\Init\Init;
use App\Polls;
use App\Files;

class PollsController extends Init
{

    public function vote($poll, $option)
    {
      $enquete = new Polls();
      $enquete->vote($poll, $option);

      return json_encode(['success' => true]);
    }

    public function answers($poll)
    {
      $retorno = null;
      $enquete = new Polls();
      $retorno['total'] = $enquete->getTotal($poll)['total'];
      $answers = $enquete->getAnswers($poll);

      foreach($answers as $answer){
        $total = $enquete->getTotalByOption($poll, $answer['id']);
        $retorno['options'][] = ['id' => $answer['id'], 'total' => $total['total']];
      }

      return json_encode($retorno);
    }
}