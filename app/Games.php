<?php

namespace App;

use App\Init\Init;

class Games extends Init{

    private $table = 'games';
    private $fts_mode = 'IN BOOLEAN MODE';
    public function getList($query = [], $pageSize = 20, $order = 'id DESC')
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
            $_WHERE .= " AND (g.title LIKE '%" . $query . "%' || g.alternative_titles LIKE '%" . $query . "%' || g.url LIKE '%" . $query . "%')";
        }

        if(defined('ORDER')){
            if(ORDERBY == 'updated'){
                $order = 'updated_at ' . ORDER;
            }elseif(ORDERBY == 'titles'){
                $order = 'title ' . ORDER;
            }elseif(ORDERBY == 'views'){
                $order = 'views ' . ORDER;
            }
        }
        
        $sql     = "SELECT g.*, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as logo, CONCAT('" . $this->getSite('url_api') . "', f2.folder, f2.title) as iconUrl, s.title as serie, r.score as scor, (SELECT count(id) as total FROM games_guides_pages WHERE games_id = g.id AND active = 1) as guides_active_pages,  (SELECT count(id) as total FROM games_guides_pages WHERE games_id = g.id AND active = 0) as guides_inactive_pages
                    FROM $this->table g
                    LEFT JOIN files as f ON g.main_art = f.id
                    LEFT JOIN files as f2 ON g.icon = f2.id
                    LEFT JOIN games_series as s ON g.games_series_id = s.id
                    LEFT JOIN games_reviews as r ON r.games_id = g.id $_WHERE_TABLE
                    WHERE g.active = 1 $_WHERE
                    ORDER BY $order
                    LIMIT $inicio, $pageSize";
        $registros   = $this->Db()->query($sql);

        $total    = $this->Db()->query("SELECT COUNT(*) as total
                                        FROM $this->table g $_WHERE_TABLE
                                        WHERE g.active = 1 $_WHERE");

        $retorno['lista'] = $registros->fetchAll(\PDO::FETCH_ASSOC);
        $retorno['total'] = $total->fetchAll(\PDO::FETCH_ASSOC)[0]['total'];
        return $retorno;
    }
    
    public function charactersBirthdays($game = null) 
    {
        $principal = $this->Db()->query("SELECT 
                                                c.id, 
                                                c.games_id, 
                                                c.birthdate, 
                                                c.name,
                                                g.url,
                                                g.title as game
                                            FROM games_characters c,
                                                 games g
                                            WHERE c.birthdate != ''
                                            AND g.id = c.games_id");
        $retorno = $principal->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }
    
    public function saveGamesCharactersBirthdays($json, $game = null) 
    {
        $sql = "INSERT INTO  games_characters_birthdays(json, games_id, created_at) VALUES (?, ?, NOW())";
        $up  =  $this->Db()->prepare($sql);
        return $up->execute([$json, $game]);
    }

    public function getGamesCharactersBirthdays($game = null) 
    {
        $principal = $this->Db()->query("SELECT id, 
                                                json
                                            FROM games_characters_birthdays
                                            WHERE date(created_at) = curdate()");
        $retorno = $principal->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function gameReleasesPlataform($releaseId) 
    {
        $sql     = "SELECT 
                        c.short_title 
                    FROM games_release_dates_consoles dc, 
                         games_consoles c 
                    WHERE dc.games_release_dates_id = $releaseId 
                    AND dc.games_consoles_id = c.id";

        $dates   = $this->Db()->query($sql);
        $retorno = $dates->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function gameReleases() 
    {
        $sql     = "SELECT 
                        d.id,
                        d.release_date, 
                        g.title as game, 
                        g.url, 
                        d.games_id, 
                        d.games_regions_id, 
                        r.abreviation, 
                        r.title as region
                    FROM 
                        games_release_dates d, 
                        games g, 
                        games_regions r 
                    WHERE g.id = d.games_id 
                    AND r.id = d.games_regions_id";

        $dates   = $this->Db()->query($sql);
        $retorno = $dates->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getUpdates($game, $page, $limit = 10){
        $pageSize = $limit;
        if(empty($page)){
            $inicio = 0;
        }else{
            $inicio = (($pageSize * $page) - $pageSize);
        }

        $_sql = "SELECT id, title, url, type, img, created_at, updated_at FROM(
                        
                    (SELECT g.id, g.title, g.url, 'game' as type, CONCAT('" . $this->getSite('url_api') . "', f2.folder, f2.title) as img, g.created_at, g.updated_at
                    FROM $this->table g
                    LEFT JOIN files f2 ON icon = f2.id
                    WHERE g.active = 1 
                    AND g.id = $game
                    ORDER BY g.updated_at DESC, g.created_at DESC, g.id DESC) UNION

                    (SELECT m.id, m.title, g.url, 'magia' as type, CONCAT('" . $this->getSite('url_api') . "', f2.folder, f2.title) as img, m.created_at, m.updated_at
                    FROM games_magics m, games g, games_magics_categories c
                    LEFT JOIN files f2 ON c.icon = f2.id
                    WHERE g.id = m.games_id
                    AND g.id = $game
                    AND m.games_magics_categories_id = c.id
                    ORDER BY m.updated_at DESC, m.created_at DESC, m.id DESC) UNION

                    (SELECT i.id, i.title, g.url, 'item' as type, IF(i.icon > 0, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title), CONCAT('" . $this->getSite('url_api') . "', f2.folder, f2.title)) as img, i.created_at, i.updated_at 
                    FROM games_itens i
                    LEFT JOIN files f ON i.icon = f.id, games g, games_configs c
                    LEFT JOIN files f2 ON c.icon_itens = f2.id
                    WHERE g.id = i.games_id
                    AND i.games_id = c.games_id
                    AND g.id = $game
                    ORDER BY i.updated_at DESC, i.created_at DESC, i.id DESC) UNION                    
                    
                    (SELECT c.id, name as title, g.url, 'personagem' as type, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img, c.created_at, c.updated_at
                    FROM games_characters c
                    LEFT JOIN files f ON c.img_mini = f.id, games g
                    WHERE c.active = 1 
                    AND g.id = c.games_id
                    AND g.id = $game
                    ORDER BY c.updated_at DESC, c.created_at DESC, c.id DESC) UNION
                    
                    (SELECT c.id, c.title, g.url, 'job' as type, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img, c.created_at, c.updated_at
                    FROM games_system_jobs c
                    LEFT JOIN files f ON c.img_mini = f.id, games g
                    WHERE g.id = c.games_id
                    AND g.id = $game
                    ORDER BY c.updated_at DESC, c.created_at DESC, c.id DESC) UNION
                    
                    (SELECT l.id, l.title, g.url, 'local' as type, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img, l.created_at, l.updated_at
                    FROM games_locations l
                    LEFT JOIN files f ON l.img = f.id, games g
                    WHERE g.id = l.games_id
                    AND g.id = $game
                    ORDER BY l.updated_at DESC, l.created_at DESC, l.id DESC) UNION

                    (SELECT s.id, s.name as title, g.url, 'summon' as type, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img, s.created_at, s.updated_at
                    FROM games_summons s
                    LEFT JOIN files f ON s.img_mini = f.id, games g
                    WHERE g.id = s.games_id
                    AND g.id = $game
                    ORDER BY s.updated_at DESC, s.created_at DESC, s.id DESC) UNION

                    (SELECT w.id, w.title, g.url, 'arma' as type, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img, w.created_at, w.updated_at
                    FROM games_weapons w
                    LEFT JOIN files f ON w.img = f.id, games g
                    WHERE g.id = w.games_id
                    AND g.id = $game
                    ORDER BY w.updated_at DESC, w.created_at DESC, w.id DESC) UNION

                    (SELECT t.id, t.name_en as title, g.url, 'troféu' as type, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img, t.created_at, t.updated_at
                    FROM trophies t
                    LEFT JOIN files f ON t.image = f.id, games g
                    WHERE g.id = t.games_id
                    AND g.id = $game
                    ORDER BY t.updated_at DESC, t.created_at DESC, t.id DESC) UNION

                    (SELECT t.id, t.name as title, g.url, 'equipamento' as type, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img, t.created_at, t.updated_at
                    FROM games_armors t
                    LEFT JOIN files f ON t.icon = f.id, games g
                    WHERE g.id = t.games_id
                    AND g.id = $game
                    ORDER BY t.updated_at DESC, t.created_at DESC, t.id DESC)

                ) as baseview ORDER BY updated_at DESC, created_at DESC, id DESC LIMIT $inicio, $pageSize";

        $sql     = $this->Db()->query($_sql);
        $registros = $sql->fetchAll(\PDO::FETCH_ASSOC);
        foreach($registros as $key => $result){
           
            if($result['type'] == 'personagem'){
                $registros[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/personagens/' . $this->url_slug($result['title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'magia'){
                $registros[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/magias/' . $this->url_slug($result['title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'habilidade mágica'){
                $registros[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/magias/' . $this->url_slug($result['title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'local'){
                $registros[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/locais/' . $this->url_slug($result['title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'summon'){
                $registros[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/summons/' . $this->url_slug($result['title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'arma'){
                $registros[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/armas/' . $this->url_slug($result['title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'item'){
                $registros[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/itens/' . $this->url_slug($result['title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'troféu'){
                $registros[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/trofeus/' . $this->url_slug($result['title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'equipamento'){
                $registros[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/equipamentos/' . $this->url_slug($result['title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'job'){
                $registros[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/jobs/' . $this->url_slug($result['title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'game'){
                $registros[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/';
            }
        }
        
        $total    = $this->Db()->query("SELECT COUNT(id) as total FROM(
                        
            (SELECT g.id, g.title, g.url, 'game' as type, CONCAT('" . $this->getSite('url_api') . "', f2.folder, f2.title) as img, g.created_at, g.updated_at
            FROM $this->table g
            LEFT JOIN files f2 ON icon = f2.id
            WHERE g.active = 1 
            AND g.id = $game
            ORDER BY g.updated_at DESC, g.created_at DESC, g.id DESC) UNION

            (SELECT m.id, m.title, g.url, 'magia' as type, CONCAT('" . $this->getSite('url_api') . "', f2.folder, f2.title) as img, m.created_at, m.updated_at
            FROM games_magics m, games g, games_magics_categories c
            LEFT JOIN files f2 ON c.icon = f2.id
            WHERE g.id = m.games_id
            AND g.id = $game
            AND m.games_magics_categories_id = c.id
            ORDER BY m.updated_at DESC, m.created_at DESC, m.id DESC) UNION

            (SELECT i.id, i.title, g.url, 'item' as type, IF(i.icon > 0, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title), CONCAT('" . $this->getSite('url_api') . "', f2.folder, f2.title)) as img, i.created_at, i.updated_at 
            FROM games_itens i
            LEFT JOIN files f ON i.icon = f.id, games g, games_configs c
            LEFT JOIN files f2 ON c.icon_itens = f2.id
            WHERE g.id = i.games_id
            AND i.games_id = c.games_id
            AND g.id = $game
            ORDER BY i.updated_at DESC, i.created_at DESC, i.id DESC) UNION                    
            
            (SELECT c.id, name as title, g.url, 'personagem' as type, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img, c.created_at, c.updated_at
            FROM games_characters c
            LEFT JOIN files f ON c.img_mini = f.id, games g
            WHERE c.active = 1 
            AND g.id = c.games_id
            AND g.id = $game
            ORDER BY c.updated_at DESC, c.created_at DESC, c.id DESC) UNION
            
            (SELECT c.id, c.title, g.url, 'job' as type, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img, c.created_at, c.updated_at
            FROM games_system_jobs c
            LEFT JOIN files f ON c.img_mini = f.id, games g
            WHERE g.id = c.games_id
            AND g.id = $game
            ORDER BY c.updated_at DESC, c.created_at DESC, c.id DESC) UNION
            
            (SELECT l.id, l.title, g.url, 'local' as type, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img, l.created_at, l.updated_at
            FROM games_locations l
            LEFT JOIN files f ON l.img = f.id, games g
            WHERE g.id = l.games_id
            AND g.id = $game
            ORDER BY l.updated_at DESC, l.created_at DESC, l.id DESC) UNION

            (SELECT s.id, s.name as title, g.url, 'summon' as type, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img, s.created_at, s.updated_at
            FROM games_summons s
            LEFT JOIN files f ON s.img_mini = f.id, games g
            WHERE g.id = s.games_id
            AND g.id = $game
            ORDER BY s.updated_at DESC, s.created_at DESC, s.id DESC) UNION

            (SELECT w.id, w.title, g.url, 'arma' as type, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img, w.created_at, w.updated_at
            FROM games_weapons w
            LEFT JOIN files f ON w.img = f.id, games g
            WHERE g.id = w.games_id
            AND g.id = $game
            ORDER BY w.updated_at DESC, w.created_at DESC, w.id DESC) UNION

            (SELECT t.id, t.name_en as title, g.url, 'troféu' as type, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img, t.created_at, t.updated_at
            FROM trophies t
            LEFT JOIN files f ON t.image = f.id, games g
            WHERE g.id = t.games_id
            AND g.id = $game
            ORDER BY t.updated_at DESC, t.created_at DESC, t.id DESC) UNION

            (SELECT t.id, t.name as title, g.url, 'equipamento' as type, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as img, t.created_at, t.updated_at
            FROM games_armors t
            LEFT JOIN files f ON t.icon = f.id, games g
            WHERE g.id = t.games_id
            AND g.id = $game
            ORDER BY t.updated_at DESC, t.created_at DESC, t.id DESC)

        ) as baseview ORDER BY updated_at DESC, created_at DESC, id DESC");

        $retorno['lista'] = $registros;
        $retorno['total'] = $total->fetchAll(\PDO::FETCH_ASSOC)[0]['total'];

        return $retorno;
    }

    public function reportScores($game)
    {
        $sql     = "SELECT 
                        (SELECT COUNT(id) FROM users_games_rates WHERE games_id = $game  AND rate = 1) as '1',
                        (SELECT COUNT(id) FROM users_games_rates WHERE games_id = $game  AND rate = 2) as '2',
                        (SELECT COUNT(id) FROM users_games_rates WHERE games_id = $game  AND rate = 3) as '3',
                        (SELECT COUNT(id) FROM users_games_rates WHERE games_id = $game  AND rate = 4) as '4',
                        (SELECT COUNT(id) FROM users_games_rates WHERE games_id = $game  AND rate = 5) as '5',
                        (SELECT COUNT(id) FROM users_games_rates WHERE games_id = $game  AND rate = 6) as '6',
                        (SELECT COUNT(id) FROM users_games_rates WHERE games_id = $game  AND rate = 7) as '7',
                        (SELECT COUNT(id) FROM users_games_rates WHERE games_id = $game  AND rate = 8) as '8',
                        (SELECT COUNT(id) FROM users_games_rates WHERE games_id = $game  AND rate = 9) as '9',
                        (SELECT COUNT(id) FROM users_games_rates WHERE games_id = $game  AND rate = 10) as '10',
                        (SELECT COUNT(id) FROM users_games_rates WHERE games_id = $game) as 'total'
                    FROM users_games_rates WHERE games_id = $game";
        $registros   = $this->Db()->query($sql);
        $retorno['lista'] = $registros->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function checkChild($game)
    {
        $sql     = "SELECT g.*, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as logo, s.title as serie, r.score as score 
                    FROM $this->table g
                    LEFT JOIN files as f ON g.main_art = f.id
                    LEFT JOIN games_series as s ON g.games_series_id = s.id
                    LEFT JOIN games_reviews as r ON r.games_id = g.id, 
                    games_parents p
                    WHERE g.active = 1
                    AND p.games_parent_id = $game
                    AND g.id = p.games_id
                    ORDER BY id DESC";
        $registros   = $this->Db()->query($sql);
        $retorno['lista'] = $registros->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getReviewByGame($game)
    {
        $sql     = "SELECT r.*, u.id as uId, u.name, u.username, CONCAT('" . $this->getSite('url_api') . "', f2.folder, f2.title) as iconUrl, a.file_url
                    FROM games_reviews r, users u
                    LEFT JOIN users_avatars as a ON u.id = a.users_id 
                    LEFT JOIN files as f2 ON a.files_id = f2.id
                    WHERE r.active = 1
                    AND u.id = r.users_id 
                    AND r.games_id = $game";

        $registros  = $this->Db()->query($sql);

        $retorno = $registros->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function gamesByUsers($user)
    {
        $sql     = "SELECT r.*, u.id as uId, u.name, u.username
                    FROM games_reviews r, users u
                    WHERE r.active = 1
                    AND u.id = r.users_id 
                    AND r.games_id = $game";

        $registros  = $this->Db()->query($sql);

        $retorno = $registros->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno[0];
    }

    public function gamesConfig($game)
    {
        $sql     = "SELECT a.*
                    FROM games_configs_guide a, games_configs c, games g
                    WHERE ((c.games_id = $game AND g.id = c.games_id)
                    OR (c.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))
                    AND a.games_configs_id = c.id";

        $registros  = $this->Db()->query($sql);

        $retorno = $registros->fetchAll(\PDO::FETCH_ASSOC);
        return isset($retorno[0]) ? $retorno[0] : null;
    }

    public function getPercentTotalDone($game)
    {
        $sql    = "SELECT 
                        (SELECT COUNT(a.id) FROM games_characters a, games g
                                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))  AND a.active = 1) as characters,
                        (SELECT COUNT(a.id) FROM games_enemies a, games g
                                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))) as enemies,
                        (SELECT COUNT(a.id) FROM games_armors a, games g
                                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))) as armors,
                        (SELECT COUNT(a.id) FROM games_skills a, games g
                                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))) as skills,
                        (SELECT COUNT(a.id) FROM games_weapons a, games g
                                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))) as weapons,
                        (SELECT COUNT(a.id) FROM games_accessories a, games g
                                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))) as accessories,
                        (SELECT COUNT(a.id) FROM games_magics a, games g
                                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))) as magics,
                        (SELECT COUNT(a.id) FROM games_summons a, games g
                                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))) as summons,
                        (SELECT COUNT(a.id) FROM games_itens a, games g
                                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))) as items,
                        (SELECT COUNT(a.id) FROM games_locations a, games g
                                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))) as locations,
                        (SELECT COUNT(a.id) FROM games_system_jobs a, games g
                                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game))) as jobs,
                        (SELECT COUNT(a.id) FROM games_guides_pages a, games g
                                        WHERE ((a.games_id = $game AND g.id = a.games_id)
                                        OR (a.games_id = g.games_parent_id AND g.games_types_id = 5 AND g.id = $game)) AND a.active = 1) as pages
                    FROM games_configs_guide";
        $registros = $this->Db()->query($sql);
        $retorno = $registros->fetchAll(\PDO::FETCH_ASSOC)[0];
        return $retorno;
    }

    public function updateViewsReviews($id)
    {
        $sql = "UPDATE games_reviews SET views = (@cur_value := views) + 1 WHERE id = " . $id;
        $up  = $this->Db()->prepare($sql);
        $up->execute();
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
        
        $sql     = "SELECT g.*, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as logo, CONCAT('" . $this->getSite('url_api') . "', f2.folder, f2.title) as iconUrl, s.title as serie, r.score as score, r.title as rTitle, r.description
                    FROM games_reviews r, $this->table g
                    LEFT JOIN files as f ON g.main_art = f.id
                    LEFT JOIN files as f2 ON g.icon = f2.id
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

    public function getReviewOficial($id)
    {
        $sql     = "SELECT g.*, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as logo, CONCAT('" . $this->getSite('url_api') . "', f2.folder, f2.title) as iconUrl, s.title as serie, r.score as score, r.title as rTitle, r.description
                    FROM games_reviews r, $this->table g
                    LEFT JOIN files as f ON g.main_art = f.id
                    LEFT JOIN files as f2 ON g.icon = f2.id
                    LEFT JOIN games_series as s ON g.games_series_id = s.id
                    WHERE g.active = 1
                    AND r.games_id = g.id
                    AND r.games_id = $id
                    ORDER BY r.id DESC";

        $registros  = $this->Db()->query($sql);

        $total      = $this->Db()->query("SELECT COUNT(*) as total
                                        FROM games_reviews r, $this->table g
                                        WHERE g.active = 1
                                        AND r.games_id = g.id
                                        AND r.games_id = $id");
        
        $_results = $registros->fetchAll(\PDO::FETCH_ASSOC);
        if(isset($_results[0])){
            $retorno['lista'] = $_results[0];
        }else{
            $retorno['lista'] = null;
        }
        $retorno['total'] = $total->fetchAll(\PDO::FETCH_ASSOC)[0]['total'];
        return $retorno;
    }

    public function getPricing($query = [], $pageSize = 20, $discount = false)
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
        if (!$discount) {
            $sql     = "SELECT g.id, g.title, g.url, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as logo, CONCAT('" . $this->getSite('url_api') . "', f2.folder, f2.title) as iconUrl, l.steam, l.apple_iphone, l.psn, l.nintendo as nintendo_link
                        FROM games g
                            LEFT JOIN files as f ON g.main_art = f.id
                            LEFT JOIN files as f2 ON g.icon = f2.id
                            LEFT JOIN games_links as l ON g.id = l.games_id,
                        games_pricing_by_apis p
                        WHERE g.active = 1
                        AND p.games_id = g.id $_WHERE
                        GROUP BY p.games_id
                        ORDER BY g.title ASC 
                        LIMIT $inicio, $pageSize";
        } else {
            $sql     = "SELECT g.id, g.title, g.url, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as logo, CONCAT('" . $this->getSite('url_api') . "', f2.folder, f2.title) as iconUrl, l.steam, l.apple_iphone, l.psn, l.nintendo as nintendo_link
                        FROM games g
                            LEFT JOIN files as f ON g.main_art = f.id
                            LEFT JOIN files as f2 ON g.icon = f2.id
                            LEFT JOIN games_links as l ON g.id = l.games_id,
                        games_pricing_by_apis p
                        WHERE g.active = 1
                        AND p.games_id = g.id
                        AND g.active_discount = 1
                        $_WHERE
                        GROUP BY p.games_id
                        ORDER BY g.title ASC 
                        LIMIT $inicio, $pageSize";

        }
        $registros  = $this->Db()->query($sql);

        $_total      = $this->Db()->query("SELECT COUNT(p.games_id) as total
                                        FROM $this->table g, games_pricing_by_apis p
                                        WHERE g.active = 1
                                        AND p.games_id = g.id $_WHERE
                                        GROUP BY p.games_id");
                                        
        $total = $_total->fetchAll(\PDO::FETCH_ASSOC);
        $retorno['lista'] = $registros->fetchAll(\PDO::FETCH_ASSOC);
        $retorno['total'] = count($total);
        return $retorno;
    }

    public function getLastPromotions()
    {
        $sql     = "SELECT g.*, p.discount_percent, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title) as logo, CONCAT('" . $this->getSite('url_api') . "', f2.folder, f2.title) as iconUrl, l.steam, l.apple_iphone, l.psn, l.nintendo as nintendo_link
                    FROM games g
                    LEFT JOIN files as f ON g.main_art = f.id
                    LEFT JOIN files as f2 ON g.icon = f2.id
                    LEFT JOIN games_links as l ON g.id = l.games_id,
                    games_pricing_by_apis p
                    WHERE g.active = 1
                    AND p.games_id = g.id
                    AND p.discount_percent > 0
                    GROUP BY p.games_id
                    ORDER BY p.discount_percent DESC 
                    LIMIT 0, 1000";
        $registros  = $this->Db()->query($sql);
                                        
        $retorno = $registros->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function addGamerReview($game, $review)
    {
        $sql = "UPDATE users_games_rates SET review = ?, created_at = NOW() WHERE games_id = ? AND users_id = ?";
        $up  = $this->Db()->prepare($sql);
        $up->execute([strip_tags($review), $game, $_SESSION['users_id']]);
    }

    public function getGamersReviews($game)
    {
        $sql = "SELECT r.*, u.username, (
                    SELECT IF(a.files_id > 0, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title), a.file_url) as avatar 
                    FROM users_avatars a, files f 
                    WHERE u.id = a.users_id AND IF(a.files_id > 0, a.files_id = f.id, 1=1) 
                    ORDER BY a.id DESC LIMIT 0, 1) as avatar
                FROM users_games_rates r, users u
                WHERE r.games_id = $game
                AND r.users_id = u.id
                AND r.review != ''
                ORDER BY r.id DESC 
                LIMIT 0,6";
        $registros   = $this->Db()->query($sql);
        $retorno['lista'] = $registros->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getExpansions($game){
        $sql     = "SELECT g.id, g.url, g.title 
                    FROM $this->table g
                    LEFT JOIN files as f ON g.main_art = f.id
                    LEFT JOIN games_series as s ON g.games_series_id = s.id
                    LEFT JOIN games_reviews as r ON r.games_id = g.id, 
                    games_parents p
                    WHERE g.active = 1
                    AND p.games_parent_id = $game
                    AND g.id = p.games_id
                    AND g.games_types_id = 3
                    ORDER BY id DESC";
        $registros   = $this->Db()->query($sql);
        $retorno['lista'] = $registros->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getDLCs($game){
        $sql     = "SELECT g.id, g.url, g.title 
                    FROM $this->table g
                    LEFT JOIN files as f ON g.main_art = f.id
                    LEFT JOIN games_series as s ON g.games_series_id = s.id
                    LEFT JOIN games_reviews as r ON r.games_id = g.id, 
                    games_parents p
                    WHERE g.active = 1
                    AND p.games_parent_id = $game
                    AND g.id = p.games_id
                    AND g.games_types_id = 2
                    ORDER BY id DESC";
        $registros   = $this->Db()->query($sql);
        $retorno['lista'] = $registros->fetchAll(\PDO::FETCH_ASSOC);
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

    public function getFullTextSearchMode(){
        return $this->fts_mode;
    }

    public function searchGames ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }

        $mode = $this->getFullTextSearchMode();
        $sql = "SELECT id, title, title as original_title, url, 'game' as type, 'null' as img, MATCH(`title`, `alternative_titles`, `url`) AGAINST ('($filter)' $mode) as relevance, alternative_titles as aux
                FROM $this->table
                -- HAVING relevance > 0 
                WHERE active = 1 
                AND MATCH(`title`, `alternative_titles`, `url`) AGAINST ('($filter)' $mode)
                ORDER BY relevance DESC
                LIMIT 0, 100";
        return $sql;
    }

    public function searchGamesMagics ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }
        $mode = $this->getFullTextSearchMode();
        $baseUrl = $this->getSite('url_api');
        $sql = "SELECT m.id, CONCAT(m.title, ' <i style=\"opacity:0.6\">(', g.title ,')</i>') as title, m.title as original_title, g.url, 'magia' as type, CONCAT('$baseUrl', f2.folder, f2.title) as img,  MATCH(m.`title`, m.`description`, m.`note`, m.`status_effect`, m.`status_attack`, m.`status_defense`, m.`acquire`) AGAINST ('($filter)' $mode) as relevance, CONCAT(m.`description`, ' ', m.`note`, ' ', m.`status_effect`, ' ', m.`status_attack`, ' ', m.`status_defense`, ' ', m.`acquire`) as aux
                FROM games_magics m, games g, games_magics_categories c
                LEFT JOIN files f2 ON c.icon = f2.id
                WHERE g.id = m.games_id
                AND m.games_magics_categories_id = c.id
                AND MATCH(m.`title`, m.`description`, m.`note`, m.`status_effect`, m.`status_attack`, m.`status_defense`, m.`acquire`) AGAINST ('($filter)' $mode)
                ORDER BY relevance DESC
                LIMIT 0, 100";

        return $sql;
    }

    public function searchGamesItens ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }
        $mode = $this->getFullTextSearchMode();
        $baseUrl = $this->getSite('url_api');
        $sql = "SELECT i.id, CONCAT(i.title, ' <i style=\"opacity:0.6\">(', g.title ,')</i>') as title, i.title as original_title, g.url, 'item' as type, IF(i.icon > 0, CONCAT('$baseUrl', f.folder, f.title), CONCAT('$baseUrl', f2.folder, f2.title)) as img,  MATCH(i.`title`, i.`description`, i.`description_eng`, i.`objective`, i.`objective_eng`, i.`find_note`, i.`purchase_note`) AGAINST ('($filter)' $mode) as relevance, CONCAT(i.`description`, ' ', i.`description_eng`, ' ', i.`objective`, ' ', i.`objective_eng`, ' ', i.`find_note`, ' ', i.`purchase_note`) as aux
                FROM games_itens i
                LEFT JOIN files f ON i.icon = f.id, games g, games_configs c
                LEFT JOIN files f2 ON c.icon_itens = f2.id
                WHERE g.id = i.games_id
                AND i.games_id = c.games_id
                AND MATCH(i.`title`, i.`description`, i.`description_eng`, i.`objective`, i.`objective_eng`, i.`find_note`, i.`purchase_note`) AGAINST ('($filter)' $mode)
                ORDER BY relevance DESC
                LIMIT 0, 100";
        // echo $sql . '<br>';
        return $sql;
    }

    public function searchGamesCharacters ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }
        $mode = $this->getFullTextSearchMode();
        $baseUrl = $this->getSite('url_api');
        $sql = "SELECT c.id, CONCAT(name, ' <i style=\"opacity:0.6\">(', g.title ,')</i>') as title, name as original_title, g.url, 'personagem' as type, CONCAT('$baseUrl', f.folder, f.title) as img,  MATCH(`name`) AGAINST ('($filter)' $mode) as relevance, '' as aux
                FROM games_characters c
                LEFT JOIN files f ON c.img_mini = f.id, games g
                WHERE c.active = 1 
                AND g.id = c.games_id
                AND MATCH(`name`) AGAINST ('($filter)' $mode)
                ORDER BY relevance DESC
                LIMIT 0, 100";
// echo $sql . '<br>';
        return $sql;
    }

    public function searchGamesSystemJobs ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }
        $mode = $this->getFullTextSearchMode();
        $baseUrl = $this->getSite('url_api');
        $sql = "SELECT c.id, CONCAT(c.title, ' <i style=\"opacity:0.6\">(', g.title ,')</i>') as title, c.title as original_title, g.url, 'job' as type, CONCAT('$baseUrl', f.folder, f.title) as img,  MATCH(c.`title`, c.`description`, c.`description_eng`, c.`body`) AGAINST ('($filter)' $mode) as relevance, CONCAT(c.`description`, ' ',  c.`description_eng`, ' ', c.`body`) as aux  
                FROM games_system_jobs c
                LEFT JOIN files f ON c.img_mini = f.id, games g
                WHERE g.id = c.games_id
                AND MATCH(c.`title`, c.`description`, c.`description_eng`, c.`body`) AGAINST ('($filter)' $mode)
                ORDER BY relevance DESC
                LIMIT 0, 100";
// echo $sql . '<br>';
        return $sql;
    }

    public function searchGamesLocations ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }
        $mode = $this->getFullTextSearchMode();
        $baseUrl = $this->getSite('url_api');
        $sql = "SELECT l.id, CONCAT(l.title, ' <i style=\"opacity:0.6\">(', g.title ,')</i>') as title, l.title as original_title, g.url, 'local' as type, CONCAT('$baseUrl', f.folder, f.title) as img,  MATCH(l.`title`, l.`description`, l.`body`) AGAINST ('($filter)' $mode) as relevance, CONCAT(l.`description`, ' ', l.`body`) as aux
                FROM games_locations l
                LEFT JOIN files f ON l.img = f.id, games g
                WHERE g.id = l.games_id
                AND MATCH(l.`title`, l.`description`, l.`body`) AGAINST ('($filter)' $mode)
                ORDER BY relevance DESC
                LIMIT 0, 100";
// echo $sql . '<br>';
        return $sql;
    }

    public function searchGamesSummons ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }
        $mode = $this->getFullTextSearchMode();
        $baseUrl = $this->getSite('url_api');
        $sql = "SELECT s.id, CONCAT(s.name, ' <i style=\"opacity:0.6\">(', g.title ,')</i>') as title, s.name as original_title, g.url, 'summon' as type, CONCAT('$baseUrl', f.folder, f.title) as img,  MATCH(s.`name`, s.`description`) AGAINST ('($filter)' $mode) as relevance, s.`description` as aux 
                FROM games_summons s
                LEFT JOIN files f ON s.img_mini = f.id, games g
                WHERE g.id = s.games_id
                AND MATCH(s.`name`, s.`description`) AGAINST ('($filter)' $mode)
                ORDER BY relevance DESC
                LIMIT 0, 100";
// echo $sql . '<br>';
        return $sql;
    }

    public function searchGamesWeapons ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }
        $mode = $this->getFullTextSearchMode();
        $baseUrl = $this->getSite('url_api');
        $sql = "SELECT w.id, CONCAT(w.title, ' <i style=\"opacity:0.6\">(', g.title ,')</i>') as title, w.title as original_title, g.url, 'arma' as type, CONCAT('$baseUrl', f.folder, f.title) as img,  MATCH(w.`title`, w.`description`, w.`description_eng`, w.`purchase_note`, w.`acquire`, w.`growth`) AGAINST ('($filter)' $mode) as relevance, CONCAT(w.`description`, ' ', w.`description_eng`, ' ', w.`purchase_note`, ' ', w.`acquire`, ' ', w.`growth`) as aux
                FROM games_weapons w
                LEFT JOIN files f ON w.img = f.id, games g
                WHERE g.id = w.games_id
                AND MATCH(w.`title`, w.`description`, w.`description_eng`, w.`purchase_note`, w.`acquire`, w.`growth`) AGAINST ('($filter)' $mode)
                ORDER BY relevance DESC
                LIMIT 0, 100";
// echo $sql . '<br>';
        return $sql;
    }

    public function searchGamesEnemies ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }
        $mode = $this->getFullTextSearchMode();
        $baseUrl = $this->getSite('url_api');
        $sql = "SELECT t.id, CONCAT(t.name, ' <i style=\"opacity:0.6\">(', g.title ,')</i>') as title, t.name as original_title, g.url, 'inimigo' as type, CONCAT('$baseUrl', f.folder, f.title) as img,  MATCH(t.`name`, t.`observacao`) AGAINST ('($filter)' $mode) as relevance, t.`observacao` as aux
                FROM games_enemies t
                LEFT JOIN files f ON t.image = f.id, games g
                WHERE g.id = t.games_id
                AND MATCH(t.`name`, t.`observacao`) AGAINST ('($filter)' $mode)
                ORDER BY relevance DESC
                LIMIT 0, 100";
// echo $sql . '<br>';
        return $sql;
    }

    public function searchGamesTrophies ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }
        $mode = $this->getFullTextSearchMode();
        $baseUrl = $this->getSite('url_api');
        $sql = "SELECT t.id, CONCAT(t.name_en, ' <i style=\"opacity:0.6\">(', g.title ,')</i>') as title, t.name_en as original_title, g.url, 'troféu' as type, CONCAT('$baseUrl', f.folder, f.title) as img,  MATCH(t.`name_en`, t.`name_ptbr`, t.`requirement_ptbr`, t.`requirement_en`, t.`guide_ptbr`, t.`guide_en`) AGAINST ('($filter)' $mode) as relevance, CONCAT(t.`name_ptbr`, t.`requirement_ptbr`, t.`requirement_en`, t.`guide_ptbr`, t.`guide_en`) as aux
                FROM trophies t
                LEFT JOIN files f ON t.image = f.id, games g
                WHERE g.id = t.games_id
                AND MATCH(t.`name_en`, t.`name_ptbr`, t.`requirement_ptbr`, t.`requirement_en`, t.`guide_ptbr`, t.`guide_en`) AGAINST ('($filter)' $mode)
                ORDER BY relevance DESC
                LIMIT 0, 100";
// echo $sql . '<br>';
        return $sql;
    }

    public function searchGamesGuidesPages ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }
        $mode = $this->getFullTextSearchMode();
        $baseUrl = $this->getSite('url_api');
        $sql = "SELECT t.id, CONCAT(t.name, ' <i style=\"opacity:0.6\">(', g.title ,')</i>') as title, t.name as original_title, g.url, 'detonado' as type, CONCAT('$baseUrl', f.folder, f.title) as img,  MATCH(t.`body`, t.`name`, t.`description`) AGAINST ('($filter)' $mode) as relevance, CONCAT(t.`body`, t.`description`) as aux
                FROM games_guides_pages t,games g
                LEFT JOIN files f ON g.icon = f.id
                WHERE g.id = t.games_id
                AND MATCH(t.`body`, t.`name`, t.`description`) AGAINST ('($filter)' $mode)
                ORDER BY relevance DESC
                LIMIT 0, 100";
// echo $sql . '<br>';
        return $sql;
    }

    public function searchGamesAccessories ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }
        $mode = $this->getFullTextSearchMode();
        $baseUrl = $this->getSite('url_api');
        $sql = "SELECT t.id, CONCAT(t.title, ' <i style=\"opacity:0.6\">(', g.title ,')</i>') as title, t.title as original_title, g.url, 'acessório' as type, CONCAT('$baseUrl', f.folder, f.title) as img,  MATCH(t.`title`, t.`description`, t.`purchase_note`,t.`acquire`) AGAINST ('($filter)' $mode) as relevance, CONCAT(t.`description`, t.`purchase_note`,t.`acquire`) as aux
                FROM games_accessories t                        
                LEFT JOIN files f ON t.icon = f.id, games g
                WHERE g.id = t.games_id
                AND MATCH(t.`title`, t.`description`, t.`purchase_note`,t.`acquire`) AGAINST ('($filter)' $mode)
                ORDER BY relevance DESC
                LIMIT 0, 100";
// echo $sql . '<br>';
        return $sql;
    }

    public function searchGamesSkills ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }
        $mode = $this->getFullTextSearchMode();
        $baseUrl = $this->getSite('url_api');
        $sql = "SELECT t.id, CONCAT(t.title, ' <i style=\"opacity:0.6\">(', g.title ,')</i>') as title, t.title as original_title, g.url, 'habilidade' as type, CONCAT('$baseUrl', f.folder, f.title) as img,  MATCH(t.`title`, t.`subtitle`, t.`description`) AGAINST ('($filter)' $mode) as relevance, CONCAT(t.`subtitle`, t.`description`) as aux
                FROM games_skills t                        
                LEFT JOIN files f ON t.image = f.id, games g
                WHERE g.id = t.games_id
                AND MATCH(t.`title`, t.`subtitle`, t.`description`) AGAINST ('($filter)' $mode)
                ORDER BY relevance DESC
                LIMIT 0, 100";
// echo $sql . '<br>';
        return $sql;
    }

    public function searchNews ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }
        $mode = $this->getFullTextSearchMode();
        $baseUrl = $this->getSite('url_api');
        $sql = "SELECT t.id, t.title, t.title as original_title, 'null' as url, 'artigo' as type, CONCAT('$baseUrl', f.folder, f.title) as img,  MATCH(t.`title`, t.`body`, t.`description`, t.`tags`) AGAINST ('($filter)' $mode) as relevance, CONCAT(t.`body`, t.`description`, t.`tags`) as aux
                FROM news t                        
                LEFT JOIN files f ON t.img_small = f.id
                WHERE MATCH(t.`title`, t.`body`, t.`description`, t.`tags`) AGAINST ('($filter)' $mode)
                ORDER BY relevance DESC
                LIMIT 0, 100";
// echo $sql . '<br>';
        return $sql;
    }

    public function searchUsers ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }
        $mode = $this->getFullTextSearchMode();
        $baseUrl = $this->getSite('url_api');
        $sql = "SELECT t.id, username as title, username as original_title, 'null' as url, 'usuário' as type, CONCAT('$baseUrl', f.folder, f.title) as img,  MATCH(t.`username`, t.`name`) AGAINST ('($filter)' $mode) as relevance, t.`name` as aux
                FROM users t, users_avatars a                       
                LEFT JOIN files f ON a.files_id = f.id
                WHERE MATCH(t.`username`, t.`name`) AGAINST ('($filter)' $mode)
                AND t.id = a.users_id
                ORDER BY relevance DESC
                LIMIT 0, 100";
// echo $sql . '<br>';
        return $sql;
    }

    public function searchGamesArmors ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }
        $mode = $this->getFullTextSearchMode();
        $baseUrl = $this->getSite('url_api');
        $sql = "SELECT t.id, CONCAT(t.name, ' <i style=\"opacity:0.6\">(', g.title ,')</i>') as title, t.name as original_title, g.url, 'equipamento' as type, CONCAT('$baseUrl', f.folder, f.title) as img,  MATCH(t.`name`, t.`description`, t.`description_eng`, t.`acquire`, t.`growth`, t.`purchase_note`, t.`effect`, t.`effect_eng`) AGAINST ('($filter)' $mode) as relevance, CONCAT(t.`description`, ' ', t.`description_eng`, ' ', t.`acquire`, ' ', t.`growth`, ' ', t.`purchase_note`, ' ', t.`effect`, ' ', t.`effect_eng`) as aux 
                FROM games_armors t
                LEFT JOIN files f ON t.icon = f.id, games g
                WHERE g.id = t.games_id
                AND MATCH(t.`name`, t.`description`, t.`description_eng`, t.`acquire`, t.`growth`, t.`purchase_note`, t.`effect`, t.`effect_eng`) AGAINST ('($filter)' $mode)
                ORDER BY relevance DESC
                LIMIT 0, 100";
// echo $sql . '<br>';
        return $sql;
    }

    public function searchAllData ($filter) {
        $filter2 = $filter;
        if($filter[0] == '"'){
            $filter2 = trim($filter, '"');
            $filter2 = '+' . implode(' +', explode(' ', $filter2)) . '*';
        }
        $mode = $this->getFullTextSearchMode();
        $baseUrl = $this->getSite('url_api');
        $sql = "SELECT t.*, MATCH(t.`title`, t.`original_title`, t.`url`, t.`aux`) AGAINST ('($filter)' $mode) as relevance
                FROM search_data t
                WHERE MATCH(t.`title`, t.`original_title`, t.`url`, t.`aux`) AGAINST ('($filter)' $mode)
                ORDER BY relevance DESC
                LIMIT 0, 100";
        return $sql;
    }

    public function search($filter, $type = null, $area = null)
    {
        $filter = explode(' ', $filter);
        $_total = count($filter);
        foreach($filter as $key => $fil){
            if($_total == 1){
                $filter[$key] = '+' . $fil . '*';
            }
        }

        $filter = implode(' ', $filter);

        if($_total > 1){
            $filter = '"' . $filter . '"';
        }
        if(is_null($area) || $area == 'Tudo'){
            $_sql    = "INSERT INTO search_data(`original_id`, `title`, `original_title`, `url`, `type`, `img`, `original_relevance`, `aux`) SELECT id, title, original_title, url, type, img, relevance, aux FROM(
                            (" . $this->searchGames($filter) . ") " . 
                            (is_null($type) 
                                ? "UNION
                                (" . $this->searchGamesMagics($filter) . ") UNION
                                (" . $this->searchGamesItens($filter) . ") UNION                    
                                (" . $this->searchGamesCharacters($filter) . ") UNION
                                (" . $this->searchGamesSystemJobs($filter) . ") UNION                        
                                (" . $this->searchGamesLocations($filter) . ") UNION
                                (" . $this->searchGamesSummons($filter) . ") UNION
                                (" . $this->searchGamesWeapons($filter) . ") UNION
                                (" . $this->searchGamesEnemies($filter) . ") UNION
                                (" . $this->searchGamesTrophies($filter) . ") UNION
                                (" . $this->searchGamesGuidesPages($filter) . ") UNION
                                (" . $this->searchGamesAccessories($filter) . ") UNION
                                (" . $this->searchGamesSkills($filter) . ") UNION
                                (" . $this->searchGamesArmors($filter) . ") UNION
                                (" . $this->searchNews($filter) . ") UNION
                                (" . $this->searchUsers($filter) . ")" 
                                : ""
                            ) ."
                        ) as baseview WHERE relevance > 0 ORDER BY relevance DESC
                        ON DUPLICATE KEY UPDATE search_data.title = baseview.title, search_data.aux = baseview.aux";
            $sql     = $this->Db()->query($_sql);
            $sql->fetchAll(\PDO::FETCH_ASSOC);
            
            $searchAll = $this->searchAllData($filter);
            $_sql = "SELECT original_id as id, title, original_title, url, type, img, relevance, aux FROM(
                ($searchAll)
            ) as baseview WHERE relevance > 0 ORDER BY relevance DESC LIMIT 0,100";
            // echo $_sql;
            $sql     = $this->Db()->query($_sql);
            $retorno = $sql->fetchAll(\PDO::FETCH_ASSOC);
        } else {
            if($area == 'Artigos'){
                $_sql_in = $this->searchNews($filter);
            }elseif($area == 'Games'){
                $_sql_in = $this->searchGames($filter);
            }elseif($area == 'Troféus'){
                $_sql_in = $this->searchGamesTrophies($filter);
            }elseif($area == 'Detonados'){
                $_sql_in = $this->searchGamesGuidesPages($filter);
            }elseif($area == 'Personagens'){
                $_sql_in = $this->searchGamesCharacters($filter);
            }elseif($area == 'Summons'){
                $_sql_in = $this->searchGamesSummons($filter);
            }elseif($area == 'Armas'){
                $_sql_in = $this->searchGamesWeapons($filter);
            }elseif($area == 'Equipamentos'){
                $_sql_in = $this->searchGamesArmors($filter);
            }elseif($area == 'Acessórios'){
                $_sql_in = $this->searchGamesAccessories($filter);
            }elseif($area == 'Inimigos'){
                $_sql_in = $this->searchGamesEnemies($filter);
            }elseif($area == 'Magias'){
                $_sql_in = $this->searchGamesMagics($filter);
            }elseif($area == 'Itens'){
                $_sql_in = $this->searchGamesItens($filter);
            }elseif($area == 'Jobs'){
                $_sql_in = $this->searchGamesSystemJobs($filter);
            }elseif($area == 'Habilidades'){
                $_sql_in = $this->searchGamesSkills($filter);
            }elseif($area == 'Locais'){
                $_sql_in = $this->searchGamesLocations($filter);
            }elseif($area == 'Usuários'){
                $_sql_in = $this->searchUsers($filter);
            }
           
            $_sql    = "SELECT id, title, original_title, url, type, img, relevance FROM(
                ($_sql_in)
            ) as baseview 
            WHERE relevance > 0 
            GROUP BY title 
            ORDER BY relevance DESC 
            LIMIT 0,100";
            $sql     = $this->Db()->query($_sql);
            $retorno = $sql->fetchAll(\PDO::FETCH_ASSOC);
        }
        // echo $_sql;

        foreach($retorno as $key => $result){
            if($result['relevance'] == 0){
                unset($retorno[$key]);
            }
            
            if($result['type'] == 'personagem'){
                $retorno[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/personagens/' . $this->url_slug($result['original_title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'magia'){
                $retorno[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/magias/' . $this->url_slug($result['original_title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'habilidade mágica'){
                $retorno[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/magias/' . $this->url_slug($result['original_title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'local'){
                $retorno[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/locais/' . $this->url_slug($result['original_title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'summon'){
                $retorno[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/summons/' . $this->url_slug($result['original_title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'arma'){
                $retorno[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/armas/' . $this->url_slug($result['original_title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'item'){
                $retorno[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/itens/' . $this->url_slug($result['original_title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'troféu'){
                $retorno[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/trofeus/' . $this->url_slug($result['original_title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'inimigo'){
                $retorno[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/inimigos/' . $this->url_slug($result['original_title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'detonado'){
                $retorno[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/detonado/' . $this->url_slug($result['original_title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'equipamento'){
                $retorno[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/equipamentos/' . $this->url_slug($result['original_title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'acessório'){
                $retorno[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/acessorios/' . $this->url_slug($result['original_title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'habilidade'){
                $retorno[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/habilidades/' . $this->url_slug($result['original_title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'usuário'){
                $retorno[$key]['url'] = $this->getSite('url') . 'membros/' . $result['original_title'] . '/';
            }elseif($result['type'] == 'artigo'){
                $retorno[$key]['url'] = $this->getSite('url') . 'noticias/' . $this->url_slug($result['original_title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'job'){
                $retorno[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/jobs/' . $this->url_slug($result['original_title']) . '/' . $result['id'] . '/';
            }elseif($result['type'] == 'game'){
                $retorno[$key]['url'] = $this->getSite('url') . 'games/' . $result['url'] . '/';
            }
        }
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

    public function getRankByViews(){
        $sql = "SELECT @rank := @rank + 1 AS `rank`, id, title
                FROM games
                CROSS JOIN (SELECT @rank := 0) as var
                ORDER BY views DESC";
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
    }

    public function getCategoriesList(){
        $sql     = "SELECT c.* 
                    FROM games_categories_list p, games_categories c, games g 
                    WHERE p.games_categories_id = c.id
                    AND g.id = p.games_id
                    AND g.active = 1
                    GROUP BY c.id
                    ORDER BY c.title";
        $lista    = $this->Db()->query($sql);
        $retorno = $lista->fetchAll(\PDO::FETCH_ASSOC);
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
        if($game){
            $sql     = "SELECT d.*, r.abreviation, r.title as region
                        FROM games_release_dates d, games_regions r
                        WHERE d.games_regions_id = r.id
                        AND d.games_id = " . $game . "
                        ORDER BY release_date DESC";
            $dates   = $this->Db()->query($sql);
            $retorno = $dates->fetchAll(\PDO::FETCH_ASSOC);
            return $retorno;
        }else{
            return null;
        }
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

    public function getCompanyByType($type){
        if($type == 'desenvolvedores'){
            $sql     = "SELECT c.* 
                        FROM `games_companies` c, games_companies_producers p, games g 
                        WHERE p.games_id = g.id 
                        AND p.games_companies_id = c.id 
                        AND g.active = 1 
                        GROUP BY c.id 
                        ORDER BY c.title ASC";
        }else{
            $sql     = "SELECT c.* 
                        FROM `games_companies` c, games_companies_publishers p, games g 
                        WHERE p.games_id = g.id 
                        AND p.games_companies_id = c.id 
                        AND g.active = 1 
                        GROUP BY c.id 
                        ORDER BY c.title ASC";
        }
        $companies   = $this->Db()->query($sql);
        $retorno     = $companies->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;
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
        $sql     = "SELECT g.id, g.title, g.url, CONCAT('" . $this->getSite('url_api') . "', f2.folder, f2.title) as iconUrl 
                    FROM games g
                    LEFT JOIN files as f2 ON g.icon = f2.id, news_games ng 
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
                        WHERE s.active = 1
                        GROUP BY s.id
                        HAVING total > 0
                        ORDER BY s.id ASC";
            $game    = $this->Db()->query($sql);
            $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        }
        return $retorno;
    }

    public function getTotalUserListsByGame($game)
    {
        $sql     = "SELECT COUNT(id) as 'desejo', 
                           (SELECT COUNT(id) FROM users_games_lists_games WHERE games_id = $game AND users_games_lists_id = 2) as 'tenho',
                           (SELECT COUNT(id) FROM users_games_lists_games WHERE games_id = $game AND users_games_lists_id = 3) as 'favoritos',
                           (SELECT COUNT(id) FROM users_games_lists_games WHERE games_id = $game AND users_games_lists_id = 4) as 'finalizei'
                    FROM users_games_lists_games 
                    WHERE games_id = $game
                    AND users_games_lists_id = 1";
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC)[0];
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
        if($id > 0){
            $sql     = "SELECT r.*, s.name as site
                        FROM games_reviews_externos r, games_reviews_sites s
                        WHERE r.games_id = $id
                        AND r.games_reviews_sites_id = s.id";
            $game    = $this->Db()->query($sql);
            $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
            return $retorno;
        }
    }

    public function updateViews($id){
        $sql = "UPDATE games SET views = (@cur_value := views) + 1 WHERE id = " . $id;
        $up  = $this->Db()->prepare($sql);
        $up->execute();
    }

    public function getParentGames($game)
    {
        $sql     = "SELECT g.url, g.id, g.title
                    FROM games g, games_parents p
                    WHERE g.id = p.games_parent_id 
                    AND p.games_id = '" . $game . "'";
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return $retorno;        
    }

    public function getDataByUrl($url)
    {
        $sql     = "SELECT g.*, t.name as type, r.score as score, s.title as serie, l.website as weburl, l.steam, l.epic, l.apple_iphone, l.apple_ipad, l.android, l.psn, l.xbox_live, l.nintendo
                    FROM games g
                    LEFT JOIN games_reviews as r ON r.games_id = g.id
                    LEFT JOIN games_series as s ON s.id = g.games_series_id
                    LEFT JOIN games_links as l ON l.games_id = g.id, games_types t 
                    WHERE t.id = g.games_types_id 
                    AND g.url LIKE '" . $url . "'";
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC);
        return (isset($retorno[0]) ? $retorno[0] : '');
    }

    public function getDataById($id, $fields = '')
    {
        if(empty($fields)){
            $game    = $this->Db()->query("SELECT * FROM $this->table WHERE id = " . $id);
        }else{
            $game    = $this->Db()->query("SELECT $fields FROM $this->table WHERE id = " . $id);
        }

        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC); 
        // echo $id . ' | ' .$fields;
        // print_r($retorno); die();   
        return (isset($retorno[0]) ? $retorno[0] : '');
    }

    public function getGameByReview($id)
    {
        $game    = $this->Db()->query("SELECT g.*, 
                                              u.username, 
                                              u.email
                                         FROM games g, 
                                              games_reviews r,
                                              users u
                                        WHERE r.games_id = g.id 
                                          AND r.users_id = u.id
                                          AND r.id = " . $id);

        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC); 
        return (isset($retorno[0]) ? $retorno[0] : '');
    }

    public function getGameMorePlayedByNowPlaying()
    {
        $sql = "SELECT n.id, 
                       g.id as game_id, 
                       COUNT(n.games_id) as TOTAL, 
                       g.title, 
                       g.url 
                    FROM nowplaying n, 
                         games g 
                    WHERE n.games_id = g.id 
                    GROUP BY games_id 
                    ORDER BY TOTAL DESC 
                    LIMIT 0, 5";
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC); 
        return $retorno;
    }

    public function getGamesMoreWellRated()
    {
        $game    = $this->Db()->query("SELECT r.*, COUNT(r.games_id) as total, g.title, g.url, g.id, TRUNCATE(SUM(rate)/COUNT(r.games_id), 2) as media FROM users_games_rates r, games g WHERE r.games_id = g.id GROUP BY games_id ORDER BY media DESC LIMIT 0, 5");
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC); 
        return $retorno;
    }

    public function checkPriceLastUpdate () 
    {
        $sql = "SELECT created_at
                    FROM games_pricing_by_apis
                    ORDER BY id DESC
                    LIMIT 0,1";
        $game    = $this->Db()->query($sql);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC); 
        return $retorno[0];      
    }

    public function getUsersWhoPlayed ($game, $limit=5)
    {
        $game    = $this->Db()->query("SELECT n.*, g.title, g.url, u.name, u.username, (
                                            SELECT IF(a.files_id > 0, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title), a.file_url) as avatar 
                                            FROM users_avatars a, files f 
                                            WHERE u.id = a.users_id AND IF(a.files_id > 0, a.files_id = f.id, 1=1) 
                                            ORDER BY a.id DESC LIMIT 0, 1) as avatar
                                        FROM nowplaying n, games g, users u
                                        WHERE n.games_id = g.id
                                        AND n.games_id = $game
                                        AND n.users_id = u.id
                                        GROUP BY users_id
                                        ORDER BY created_at DESC
                                        LIMIT 0, $limit");
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC); 
        return $retorno; 
    }

    public function getUsersWhoRated ($game, $limit=5)
    {
        $game    = $this->Db()->query("SELECT r.*, g.title, g.url, u.name, u.username, (
                                            SELECT IF(a.files_id > 0, CONCAT('" . $this->getSite('url_api') . "', f.folder, f.title), a.file_url) as avatar 
                                            FROM users_avatars a, files f 
                                            WHERE u.id = a.users_id AND IF(a.files_id > 0, a.files_id = f.id, 1=1) 
                                            ORDER BY a.id DESC LIMIT 0, 1) as avatar
                                        FROM users_games_rates r, games g, users u
                                        WHERE r.games_id = g.id
                                        AND r.games_id = $game 
                                        AND r.users_id = u.id
                                        ORDER BY rate DESC 
                                        LIMIT 0, $limit");
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC); 
        return $retorno;                                        
    }

    public function getGamesMediaByUsers ($game) 
    {
        $game    = $this->Db()->query("SELECT r.*, COUNT(r.games_id) as total, g.title, g.url, TRUNCATE(SUM(rate)/COUNT(r.games_id), 2) as media FROM users_games_rates r, games g WHERE r.games_id = g.id AND r.games_id = $game GROUP BY games_id ORDER BY media DESC LIMIT 0, 5");
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC); 
        return $retorno;
    }

    public function getGameByGuide($id)
    {
        $game    = $this->Db()->query("SELECT g.*, 
                                              p.name, 
                                              p.games_id, 
                                              p.name
                                              -- u.username,
                                              -- u.email 
                                        FROM games g, 
                                             games_guides_pages p
                                             -- users u
                                       WHERE p.games_id = g.id
                                        -- AND u.id = p.users_id 
                                         AND p.id = " . $id);
        $retorno = $game->fetchAll(\PDO::FETCH_ASSOC); 
        return (isset($retorno[0]) ? $retorno[0] : '');
    }
}
