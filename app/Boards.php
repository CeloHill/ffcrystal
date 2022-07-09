<?php

namespace App;

use App\Init\Init;

class Boards extends Init{

    private $table = 'boards';


    public function getBoardsPosts($area, $filter)
    {
      if(isset($_SESSION['users_id'])){
          $select   = "(SELECT COUNT(id) as likes FROM boards_likes lu WHERE lu.boards_id = b.id AND lu.users_id = " . $_SESSION['users_id'] . " ) as liked";
      }else{
          $select   = "0 as liked";
      }
      
      $where = '';
      if(!empty($area) && $area > 0){
        $where = 'b.boards_categories_id = ' . $area . ' AND ';
      }
      if(isset($filter['user'])){
        $where .= 'b.users_id = ' . $filter['user'] . ' AND ';
      }

      $sql     = "SELECT b.id, c.title as category, l.access_key, l.title as link_title, l.description as link_description, l.link as link_link, l.external_key as link_external_key, l.tipo as link_tipo, REPLACE(b.content, '\r\n', '<br />') as content, b.boards_categories_id, b.users_id, b.created_at, b.updated_at, u.username, u.system_users_id, u.name, (
                      SELECT IF(a.files_id > 0, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title), a.file_url) as avatar 
                      FROM users_avatars a, files f 
                      WHERE u.id = a.users_id AND IF(a.files_id > 0, a.files_id = f.id, 1=1) 
                      ORDER BY a.id DESC LIMIT 0, 1) as avatar,
                    false as showMenuLateral,
                    false as showModalReport,
                    CONCAT('" . $this->getSite('url') . "', fl.folder, fl.title) as link_image_url,
                    CONCAT('" . $this->getSite('url') . "', gf.folder, gf.title) as image,
                    (SELECT COUNT(id) as likes FROM boards_likes l WHERE l.boards_id = b.id ) as likes,
                    (SELECT COUNT(id) as comments FROM commentaries c WHERE c.fk_table = 'boards' AND c.fk = b.id ) as comments,
                    " . $select . "
                    FROM boards b
                    LEFT JOIN links as l ON b.links_id = l.id
                    LEFT JOIN boards_files as bf ON bf.boards_id = b.id
                    LEFT JOIN files as fl ON l.image = fl.id
                    LEFT JOIN files as gf ON bf.files_id = gf.id, users u, boards_categories c
                    WHERE $where u.id = b.users_id
                    AND c.id = b.boards_categories_id
                    ORDER BY b.created_at DESC
                    LIMIT 0, 30";
      $registros   = $this->Db()->query($sql);

      $retorno = $registros->fetchAll(\PDO::FETCH_ASSOC);

      return $retorno;
    }

    public function unlike($post) 
    {
        $sql = "DELETE FROM `boards_likes` WHERE boards_id = $post AND users_id = " . $_SESSION['users_id'];
        $delete  = $this->Db()->prepare($sql);
        if($delete->execute()){
            return true;
        }else{
            return false;
        }
    }

    public function like($post)
    {
        $sql = "INSERT INTO `boards_likes`(`boards_id`, `users_id`) VALUES ($post, " . $_SESSION['users_id'] . ")";
        $insert  = $this->Db()->prepare($sql);
        if($insert->execute()){
            return true;
        }else{
            return false;
        }
    }

    public function remove($post)
    {
      $sql = "DELETE FROM `boards` WHERE id = $post AND users_id = " . $_SESSION['users_id'];
      $delete  = $this->Db()->prepare($sql);
      if($delete->execute()){
          return true;
      }else{
          return false;
      }
    }

    public function getBoard($board)
    {
      if(isset($_SESSION['users_id'])){
          $where   = "(SELECT COUNT(id) as likes FROM boards_likes lu WHERE lu.boards_id = b.id AND lu.users_id = " . $_SESSION['users_id'] . " ) as liked";
      }else{
          $where   = "0 as liked";
      }
      $sql     = "SELECT b.id, c.title as category, l.access_key, l.title as link_title, l.description as link_description, l.link as link_link, l.external_key as link_external_key, l.tipo as link_tipo, REPLACE(b.content, '\r\n', '<br />') as content, b.boards_categories_id, b.users_id, b.created_at, b.updated_at, u.username, u.system_users_id, u.name, (
                      SELECT IF(a.files_id > 0, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title), a.file_url) as avatar 
                      FROM users_avatars a, files f 
                      WHERE u.id = a.users_id AND IF(a.files_id > 0, a.files_id = f.id, 1=1) 
                      ORDER BY a.id DESC LIMIT 0, 1) as avatar,
                    false as showMenuLateral,
                    false as showModalReport,
                    CONCAT('" . $this->getSite('url') . "', fl.folder, fl.title) as link_image_url,
                    CONCAT('" . $this->getSite('url') . "', gf.folder, gf.title) as image,
                    (SELECT COUNT(id) as likes FROM boards_likes l WHERE l.boards_id = b.id ) as likes,
                    " . $where . "
                    FROM boards b 
                    LEFT JOIN links as l ON b.links_id = l.id
                    LEFT JOIN boards_files as bf ON bf.boards_id = b.id
                    LEFT JOIN files as fl ON l.image = fl.id
                    LEFT JOIN files as gf ON bf.files_id = gf.id, users u, boards_categories c
                    WHERE b.id = $board
                    AND u.id = b.users_id
                    AND c.id = b.boards_categories_id
                    ORDER BY b.created_at DESC
                    LIMIT 0, 30";
      $registros   = $this->Db()->query($sql);

      $retorno = $registros->fetchAll(\PDO::FETCH_ASSOC);

      return $retorno;
      }

    public function checkLike($board)
    {
        $sql = "SELECT COUNT(id) as liked FROM boards_likes l WHERE l.boards_id = $board AND l.users_id = " . $_SESSION['users_id'];
        $row = $this->Db()->query($sql);
        $retorno = $row->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function addPost($dados)
    {
      $sql = "INSERT INTO boards(users_id, links_id, boards_categories_id, content, blocked, created_at) VALUES (?, ?, ?, ?, false, NOW())";
      $insert  = $this->Db()->prepare($sql);
      
      if($insert->execute([$_SESSION['users_id'], (isset($dados['link_id']) && $dados['link_id'] !== 'null' ? $dados['link_id'] : NULL), ($dados['area'] == 0 ? 1 : $dados['area']), $dados['conteudo']])){
        if (isset($dados['postImage']) && $dados['postImage'] > 0) {
          $this->addImageToPost($dados['postImage'], $this->getLastId()['id']);
        }
 
        return true;
      }else{
          return false;
      }
    }

    public function getLastId() 
    {
      $sql = "SELECT * FROM boards ORDER BY id DESC LIMIT 0,1";
      $row = $this->Db()->query($sql);
      $retorno = $row->fetchAll(\PDO::FETCH_ASSOC);
      return $retorno[0];
    }

    public function addImageToPost($file, $board) 
    {
      $sql = "INSERT INTO boards_files(boards_id, files_id) VALUES (" . $board . ", " . $file . ")";
      $insert  = $this->Db()->prepare($sql);
      if($insert->execute()){
          return true;
      }else{
          return false;
      }
    }

    public function updateClicks($id)
    {
        $sql = "UPDATE $this->table SET clicks = (@cur_value := clicks) + 1 WHERE id = " . $id;
        $up  = $this->Db()->prepare($sql);
        $up->execute();
    }
}
