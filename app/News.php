<?php

namespace App;

use App\Init\Init;

class News extends Init{

    private $table = 'news';

    public function getDestaquesOld()
    {
        $sql = "SELECT n.*, u.id as uId, u.name, (SELECT id FROM news_categories_list c WHERE n.id = c.news_id AND c.news_categories_id = 9) as special 
                FROM news n, users u
                WHERE n.feature = 1 
                AND n.active = 1
                AND u.id = n.users_id 
                ORDER BY n.id DESC 
                LIMIT 0, 4";
        $registros    = $this->Db()->query($sql);

        $retorno['lista'] = $registros->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getDestaques()
    {
        $sql = "SELECT id, 
                       title, 
                       created_at, 
                       updated_at, 
                       type, 
                       url, 
                       uId, 
                       name, 
                       score, 
                       img_small, 
                       img_feature, 
                       description, 
                       special,
                       guide
                    FROM(
                        
            (SELECT n.id, 
                    n.title, 
                    n.created_at, 
                    n.updated_at, 
                    n.description,
                    n.img_small,
                    n.img_feature,
                    u.id as uId, 
                    u.name, 
                    IF(
                        (SELECT id FROM news_categories_list c WHERE n.id = c.news_id AND c.news_categories_id = 14) > 0, 
                        (SELECT g.url FROM news_games c, games g WHERE n.id = c.news_id AND c.games_id = g.id),
                        null) as url,
                    'news' as type,
                    null as score,
                    (SELECT id FROM news_categories_list c WHERE n.id = c.news_id AND c.news_categories_id = 9) as special,
                    (SELECT id FROM news_categories_list c WHERE n.id = c.news_id AND c.news_categories_id = 14) as guide
                FROM news n, users u
                WHERE n.feature = 1 
                AND n.active = 1
                AND u.id = n.users_id 
                ORDER BY n.id DESC 
                LIMIT 0, 4) UNION

            (SELECT n.id, 
                    n.title, 
                    n.created_at, 
                    n.updated_at, 
                    n.description,
                    n.featured_img_small as img_small,
                    n.cover_img as img_feature,                    
                    u.id as uId, 
                    u.name, 
                    g.url, 
                    'review' as type,
                    n.score,
                    null as special,
                    null as guide
                FROM games_reviews n, users u, games g
                WHERE n.active = 1
                AND u.id = n.users_id 
                AND n.games_id = g.id
                ORDER BY n.id DESC 
                LIMIT 0, 4)

        ) as baseview ORDER BY created_at DESC LIMIT 0,4";
        $registros    = $this->Db()->query($sql);

        $retorno['lista'] = $registros->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getSubDestaques($limit)
    {
        $teste   = $this->Db()->query("SELECT * 
                                         FROM games 
                                     ORDER BY id DESC 
                                     LIMIT 0, $limit");
        $retorno = $teste->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function updateViews($id){
        $sql = "UPDATE news SET views = (@cur_value := views) + 1 WHERE id = " . $id;
        $up  = $this->Db()->prepare($sql);
        $up->execute();
    }

    public function getArticle($id)
    {
        $sql     = "SELECT n.*, 
                           u.id as uId, 
                           u.name, 
                           u.username, 
                           u.email,
                           u.system_users_id, 
                           (SELECT COUNT(reactions.user_token_id) as reactTotal FROM reactions WHERE fk=$id AND fk_table='news') as reactTotal, 
                           GROUP_CONCAT((SELECT GROUP_CONCAT(g.title SEPARATOR ', ') FROM news_spoilers s, games g WHERE s.news_id = n.id AND s.games_id = g.id)) as spoilers,
                           a.file_url,
                           CONCAT('" . $this->getSite('url_api') . "', f2.folder, f2.title) as iconUrl
                    FROM $this->table n, users u
                    LEFT JOIN users_avatars as a ON u.id = a.users_id 
                    LEFT JOIN files as f2 ON a.files_id = f2.id
                    WHERE n.id = $id
                    AND u.id = n.users_id";
        $rows    = $this->Db()->query($sql);
        $retorno = $rows->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function countByGame($game)
    {
        $count   = $this->Db()->query("SELECT COUNT(g.id) as total FROM news_games g, news n WHERE g.news_id = n.id AND g.games_id = $game");
        $retorno = $count->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0]['total'];
    }

    public function getCategoryById($id)
    {
        $row   = $this->Db()->query("SELECT id, title FROM news_categories WHERE id = $id");
        $retorno = $row->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function getCategorias()
    {
        $sql     = "SELECT c.*, COUNT(n.id) AS total
                    FROM news_categories c 
                    LEFT JOIN news_categories_list as l ON l.news_categories_id = c.id
                    LEFT JOIN news as n ON l.news_id = n.id
                    WHERE n.active = 1
                    GROUP BY c.id
                    HAVING total > 0
                    ORDER BY c.title ASC";
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getList($query = '', $pageSize = 20, $filter = [], $order = 'id DESC')
    {
        if(!defined('PAGINA')){
            $inicio = 0;
            define('PAGINA', 1);
        }else{
            $inicio = (($pageSize * PAGINA) - $pageSize);
        }
        
        $_WHERE = '';
        $_WHERE_TABLE = '';

        if(defined('CATEGORIA')){
            $_WHERE_TABLE = ', news_categories_list c';
            $_WHERE .= ' AND n.id = c.news_id AND c.news_categories_id = ' . CATEGORIA;
        }

        if(!empty($query)){
            $_WHERE .= " AND n.title LIKE '%" . $query . "%'";
        }

        // if(count($filter) > 0){
        //     if(isset($filter[0]['where'])){
        //         $_WHERE .= $filter[0]['where'];
        //     }
        // }
        if(count($filter) > 0){
            $_WHERE_TABLE .= (isset($filter[0]['table'])) ? $filter[0]['table'] : '';
            $_WHERE       .= (isset($filter[0]['where'])) ? $filter[0]['where'] : '';
        }
        $sql     = "SELECT n.*, 
                           u.id as uId, 
                           u.name, 
                           (SELECT COUNT(id) as comentarios FROM commentaries c WHERE c.fk = n.id AND c.fk_table = 'news') as comentarios, GROUP_CONCAT((SELECT GROUP_CONCAT(g.title SEPARATOR ', ') FROM news_spoilers s, games g WHERE s.news_id = n.id AND s.games_id = g.id)) as spoilers, 
                           (SELECT id FROM news_categories_list c WHERE n.id = c.news_id AND c.news_categories_id = 9) as special,
                           (SELECT id FROM news_categories_list c WHERE n.id = c.news_id AND c.news_categories_id = 14) as guide
                    FROM $this->table n, users u $_WHERE_TABLE
                    WHERE n.active = 1
                    AND (SELECT id FROM news_categories_list c WHERE n.id = c.news_id AND c.news_categories_id = 14) IS NULL
                    AND u.id = n.users_id $_WHERE
                    GROUP BY n.id
                    ORDER BY n.id DESC 
                    LIMIT $inicio, $pageSize";

        // echo print_r($filter[0]['where']); die();
        // echo $sql; die();
        $registros  = $this->Db()->query($sql);

        $total      = $this->Db()->query("SELECT COUNT(*) as total
                                        FROM $this->table n $_WHERE_TABLE
                                        WHERE n.active = 1 $_WHERE");

        $retorno['lista'] = $registros->fetchAll(\PDO::FETCH_ASSOC);
        $retorno['total'] = $total->fetchAll(\PDO::FETCH_ASSOC)[0]['total'];
        return $retorno;        
    }

}
