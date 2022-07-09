<?php

namespace App;

use App\Init\Init;

class Games extends Init{

    private $table = 'games';
    public function getList($query = [], $pageSize = 20)
    {
        if(!defined('PAGINA')){
            $inicio = 0;
            define('PAGINA', 1);
        }else{
            $inicio = (($pageSize * PAGINA) - $pageSize);
        }
        
        $_WHERE = '';
        $_WHERE_TABLE = '';

        if(defined('SERIE')){
            $_WHERE .= ' AND g.games_series_id = ' . SERIE;
        }

        if(defined('PLATAFORMA')){
            $_WHERE_TABLE .= ', games_consoles_list c';
            $_WHERE .= ' AND g.id = c.games_id AND c.games_consoles_id = ' . PLATAFORMA;
        }

        if(defined('DESENVOLVEDOR')){
            $_WHERE_TABLE .= ', games_companies_producers pro';
            $_WHERE .= ' AND g.id = pro.games_id AND pro.games_companies_id = ' . DESENVOLVEDOR;
        }

        if(defined('PUBLICADOR')){
            $_WHERE_TABLE .= ', games_companies_publishers pub';
            $_WHERE .= ' AND g.id = pub.games_id AND pub.games_companies_id = ' . PUBLICADOR;
        }

        if(defined('CATEGORIA')){
            $_WHERE_TABLE .= ', games_categories_list cat';
            $_WHERE .= ' AND g.id = cat.games_id AND cat.games_categories_id = ' . CATEGORIA;
        }

        if(!empty($query)){
            $_WHERE .= " AND g.title LIKE '%" . $query . "%'";
        }
        
        $sql     = "SELECT g.*, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as logo, s.title as serie, r.score as score 
                    FROM $this->table g
                    LEFT JOIN files as f ON g.main_art = f.id
                    LEFT JOIN games_series as s ON g.games_series_id = s.id
                    LEFT JOIN games_reviews as r ON r.games_id = g.id $_WHERE_TABLE
                    WHERE g.active = 1 $_WHERE
                    ORDER BY id DESC 
                    LIMIT $inicio, $pageSize";
        $registros   = $this->Db()->query($sql);

        $total    = $this->Db()->query("SELECT COUNT(*) as total
                                        FROM $this->table g $_WHERE_TABLE
                                        WHERE g.active = 1 $_WHERE");

        $retorno['lista'] = $registros->fetchAll(\PDO::FETCH_ASSOC);
        $retorno['total'] = $total->fetchAll(\PDO::FETCH_ASSOC)[0]['total'];
        return $retorno;
    }

    public function getReviewByGame($game)
    {
        $sql     = "SELECT r.*, u.id as uId, u.name
                    FROM games_reviews r, users u
                    WHERE r.active = 1
                    AND u.id = r.users_id 
                    AND r.games_id = $game";

        $registros  = $this->Db()->query($sql);

        $retorno = $registros->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];

    }

    public function getReviews($query = [], $pageSize = 20)
    {
        if(!defined('PAGINA')){
            $inicio = 0;
            define('PAGINA', 1);
        }else{
            $inicio = (($pageSize * PAGINA) - $pageSize);
        }
        
        $_WHERE = '';
        $_WHERE_TABLE = '';

        if(defined('SERIE')){
            $_WHERE .= ' AND g.games_series_id = ' . SERIE;
        }

        if(defined('PLATAFORMA')){
            $_WHERE_TABLE = ', games_consoles_list c';
            $_WHERE .= ' AND g.id = c.games_id AND c.games_consoles_id = ' . PLATAFORMA;
        }

        if(!empty($query)){
            $_WHERE .= " AND g.title LIKE '%" . $query . "%'";
        }
        
        $sql     = "SELECT g.*, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as logo, s.title as serie, r.score as score, r.title as rTitle, r.description
                    FROM games_reviews r, $this->table g
                    LEFT JOIN files as f ON g.main_art = f.id
                    LEFT JOIN games_series as s ON g.games_series_id = s.id $_WHERE_TABLE
                    WHERE g.active = 1
                    AND r.games_id = g.id $_WHERE
                    ORDER BY r.id DESC 
                    LIMIT $inicio, $pageSize";

        $registros  = $this->Db()->query($sql);

        $total      = $this->Db()->query("SELECT COUNT(*) as total
                                        FROM games_reviews r, $this->table g $_WHERE_TABLE
                                        WHERE g.active = 1
                                        AND r.games_id = g.id $_WHERE");

        $retorno['lista'] = $registros->fetchAll(\PDO::FETCH_ASSOC);
        $retorno['total'] = $total->fetchAll(\PDO::FETCH_ASSOC)[0]['total'];
        return $retorno;
    }

    public function getCharacters($query = [], $pageSize = 20)
    {
        if(!defined('PAGINA')){
            $inicio = 0;
            define('PAGINA', 1);
        }else{
            $inicio = (($pageSize * PAGINA) - $pageSize);
        }
        
        $_WHERE = '';
        $_WHERE_TABLE = '';

        if(defined('SERIE')){
            $_WHERE .= ' AND g.games_series_id = ' . SERIE;
        }

        if(defined('PLATAFORMA')){
            $_WHERE_TABLE = ', games_consoles_list c';
            $_WHERE .= ' AND g.id = c.games_id AND c.games_consoles_id = ' . PLATAFORMA;
        }

        if(!empty($query)){
            $_WHERE .= " AND (g.title LIKE '%" . $query . "%' || ch.name LIKE '%" . $query . "%')";
        }
        
        $sql     = "SELECT g.*, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as avatar, s.title as serie, ch.name, ch.id as cid
                    FROM games_characters ch
                    LEFT JOIN files as f ON ch.img_mini = f.id, $this->table g
                    LEFT JOIN games_series as s ON g.games_series_id = s.id $_WHERE_TABLE
                    WHERE g.active = 1
                    AND ch.games_id = g.id $_WHERE
                    ORDER BY ch.id DESC 
                    LIMIT $inicio, $pageSize";

        $registros  = $this->Db()->query($sql);

        $total      = $this->Db()->query("SELECT COUNT(*) as total
                                        FROM games_characters ch, $this->table g $_WHERE_TABLE
                                        WHERE g.active = 1
                                        AND ch.games_id = g.id $_WHERE");

        $retorno['lista'] = $registros->fetchAll(\PDO::FETCH_ASSOC);
        $retorno['total'] = $total->fetchAll(\PDO::FETCH_ASSOC)[0]['total'];
        return $retorno;
    }

    public function search($filter)
    {
        $_sql    = "SELECT id, title, url 
                    FROM $this->table 
                    WHERE (title LIKE '%" . $filter . "%' 
                    OR alternative_titles LIKE '%" . $filter . "%' 
                    OR url LIKE '%" . $filter . "%')
                    AND active = 1 LIMIT 0, 10";
        $sql     = $this->Db()->query($_sql);
        $retorno = $sql->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getCategories($game){
        $sql     = "SELECT c.* 
                    FROM games_categories_list p, games_categories c 
                    WHERE p.games_categories_id = c.id 
                    AND p.games_id = " . $game;
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getReleaseDatesConsoles($id){
        $sql     = "SELECT c.*
                    FROM games_release_dates_consoles dc, games_consoles c
                    WHERE dc.games_consoles_id  = c.id
                    AND dc.games_release_dates_id = $id
                    ORDER BY dc.games_regions_id ASC";
        $dates   = $this->Db()->query($sql);
        $retorno = $dates->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }
    public function getReleaseDatesPublishers($id){
        $sql     = "SELECT c.*
                    FROM games_companies_publishers dp, games_companies c
                    WHERE dp.games_companies_id  = c.id
                    AND dp.games_release_dates_id = $id
                    ORDER BY dp.games_regions_id ASC";
        $dates   = $this->Db()->query($sql);
        $retorno = $dates->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }
    public function getReleaseDates($game){
        $sql     = "SELECT d.*, r.abreviation, r.title as region
                    FROM games_release_dates d, games_regions r
                    WHERE d.games_regions_id = r.id
                    AND d.games_id = " . $game . "
                    ORDER BY release_date DESC";
        $dates   = $this->Db()->query($sql);
        $retorno = $dates->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getReleaseDatesTimeline($game){
        $sql     = "SELECT d.*, r.abreviation
                    FROM games_release_dates d, games_regions r
                    WHERE d.games_regions_id = r.id
                    AND d.games_id = " . $game . "
                    ORDER BY d.release_date DESC";
        $dates   = $this->Db()->query($sql);
        $retorno = $dates->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getConsoleById($console){
        $sql     = "SELECT c.*
                    FROM games_consoles c
                    WHERE c.id = " . $console;
        $dates   = $this->Db()->query($sql);
        $retorno = $dates->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function getCategoryById($id){
        $sql     = "SELECT c.*
                    FROM games_categories c
                    WHERE c.id = " . $id;
        $dates   = $this->Db()->query($sql);
        $retorno = $dates->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function getCompanyById($id){
        $sql     = "SELECT c.*
                    FROM games_companies c
                    WHERE c.id = " . $id;
        $dates   = $this->Db()->query($sql);
        $retorno = $dates->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function getConsolesList($table = '', $where = ''){
        $sql     = "SELECT c.*, COUNT(l.id) AS total
                    FROM $table games_consoles c 
                    LEFT JOIN games_consoles_list as l ON l.games_consoles_id = c.id
                    LEFT JOIN games as g ON g.id = l.games_id
                    WHERE g.active = 1 $where
                    GROUP BY c.id
                    HAVING total > 0
                    ORDER BY c.id ASC";
        $dates   = $this->Db()->query($sql);
        $retorno = $dates->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getConsoles($game)
    {
        $sql     = "SELECT c.*
                    FROM games_consoles c, games_consoles_list l
                    WHERE l.games_consoles_id = c.id
                    AND l.games_id = " . $game;
        $dates   = $this->Db()->query($sql);
        $retorno = $dates->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getGamesByNews($news)
    {
        $sql     = "SELECT g.id, g.title, g.url 
                    FROM games g, news_games ng 
                    WHERE ng.games_id = g.id 
                    AND ng.news_id = " . $news;
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        
        return $retorno;
    }

    public function getGamesNextReleases()
    {
        $sql     = "SELECT g.id, g.title, g.url, g.poster, d.release_date
                    FROM games g, games_release_dates d 
                    WHERE d.games_id = g.id 
                    AND d.release_date >= CURDATE()
                    GROUP BY g.id
                    ORDER BY d.release_date ASC 
                    LIMIT 0,3";
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        
        return $retorno;
    }

    public function getSeries($game = 0)
    {
        if($game == 0){
            $sql     = "SELECT s.*, COUNT(g.id) AS total
                        FROM games_series s 
                        LEFT JOIN games as g ON g.games_series_id = s.id
                        WHERE s.active = 1 AND s.id != 1
                        GROUP BY s.id
                        HAVING total > 0
                        ORDER BY s.id ASC";
            $game    = $this->Db()->query($sql);
            $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        }
        return $retorno;
    }

    public function getSerieById($id){
        $sql     = "SELECT s.*
                    FROM games_series s
                    WHERE s.active = 1 
                    AND s.id = $id";
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function getCompanies($game, $tipo){
        $sql     = "SELECT c.* 
                    FROM games_companies_" . $tipo . " p, games_companies c 
                    WHERE p.games_companies_id = c.id 
                    AND p.games_id = " . $game. "
                    GROUP BY c.title";
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getBoxes($game, $console = null, $region = null){
        $_where  = ($console !== null) ? ' AND b.games_consoles_id = ' . $console : '';
        $_where .= ($region !== null) ? ' AND b.games_regions_id = ' . $region : '';
        $sql     = "SELECT CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as boxes, games_consoles_id, short_title, c.title as plataforma
                    FROM games_main_boxes b, files f, games_consoles c 
                    WHERE b.files_id = f.id 
                    $_where
                    AND c.id = b.games_consoles_id
                    AND b.games_id = '" . $game . "'";
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;        
    }
    public function getBoxesGeral($game){
        $sql     = "SELECT CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as boxes, games_consoles_id 
                    FROM games_boxes b, files f 
                    WHERE b.files_id = f.id 
                    AND b.games_id = '" . $game . "'";
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;        
    }

    public function getInternetScore($id)
    {
        $sql     = "SELECT r.*, s.name as site
                    FROM games_reviews_externos r, games_reviews_sites s
                    WHERE r.games_id = $id
                    AND r.games_reviews_sites_id = s.id";
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getDataByUrl($url)
    {
        $sql     = "SELECT g.*, t.name as type, r.score as score 
                    FROM games g
                    LEFT JOIN games_reviews as r ON r.games_id = g.id, games_types t 
                    WHERE t.id = g.games_types_id 
                    AND g.url LIKE '" . $url . "'";
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function getDataById($id, $fields = '')
    {
        if(empty($fields)){
            $game    = $this->Db()->query("SELECT * FROM $this->table WHERE id = " . $id);
        }else{
            $game    = $this->Db()->query("SELECT $fields FROM $this->table WHERE id = " . $id);
        }

        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);    
        return $retorno[0];
    }
}
