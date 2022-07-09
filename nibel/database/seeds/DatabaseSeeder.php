<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(FilesTypesTableSeeder::class);
        $this->call(UsersTableSeeder::class);
        $this->call(UsersStatusTableSeeder::class);
        $this->call(GamesConsolesTableSeeder::class);
        $this->call(GamesCategoriesGroupsTableSeeder::class);
        $this->call(SystemMenuTableSeeder::class);
        $this->call(SystemUsersTableSeeder::class);
        $this->call(SystemModulesTableSeeder::class);
    }
}

class FilesTypesTableSeeder extends Seeder 
{
    
    public function run()
    {
        $data = [
                    [
                        'title' => 'Imagens',
                        'extension' => 'jpg,jpeg,png,gif,btm,bmp',
                        'created_at' => date("Y-m-d H:i:s"),
                        'updated_at' => date("Y-m-d H:i:s")
                    ],[
                        'title' => 'PDF',
                        'extension' => 'pdf',
                        'created_at' => date("Y-m-d H:i:s"),
                        'updated_at' => date("Y-m-d H:i:s")
                    ],[
                        'title' => 'Icone',
                        'extension' => 'Ico',
                        'created_at' => date("Y-m-d H:i:s"),
                        'updated_at' => date("Y-m-d H:i:s")
                    ]
                ];
                
        DB::table('files_types')->insert($data);
    }

}

class UsersTableSeeder extends Seeder 
{
    
    public function run()
    {
        $data = [
                    [
                        'name'              => 'root',
                        'users_status_id'   => 3,
                        'system_users_id'   => 1,
                        'email'             => 'celohill@gmail.com',
                        'password'          => '$2y$12$AaFYAggssNQCnkIEZGJ1Qe/uiSkIudrAyGbeytbWUN5dPFstvoeAi',
                        'email_verified_at' => date("Y-m-d H:i:s"),
                        'active'            => 1,
                        'created_at'        => date("Y-m-d H:i:s"),
                        'updated_at'        => date("Y-m-d H:i:s")
                    ]
                ];

        DB::table('users')->insert($data);
    }

}

class UsersStatusTableSeeder extends Seeder 
{
    
    public function run()
    {
        $data = [
                    [
                        'title' => 'Ocupado',
                        'class' => 'is-busy',
                    ],
                    [
                        'title' => 'Ausente',
                        'class' => 'is-idle',
                    ],
                    [
                        'title' => 'Offline',
                        'class' => 'is-offline',
                    ],
                    [
                        'title' => 'Online',
                        'class' => 'is-online',
                    ]
                ];

        DB::table('users_status')->insert($data);
    }

}

class GamesCategoriesGroupsTableSeeder extends Seeder 
{
    
    public function run()
    {
        $data = [
                    [
                        'title' => 'Ação e Aventura',
                        'order' => 1,
                    ],
                    [
                        'title' => 'RPG e Estratégia',
                        'order' => 2,
                    ],
                    [
                        'title' => 'Corrida e Simuladores',
                        'order' => 3,
                    ],
                    [
                        'title' => 'Esportes',
                        'order' => 4,
                    ],
                    [
                        'title' => 'Outros',
                        'order' => 5,
                    ]
                ];

        DB::table('games_categories_groups')->insert($data);
    }

}

class GamesConsolesTableSeeder extends Seeder 
{
    
    public function run()
    {

        $data = [
                    [
                        'users_id' => 1,
                        'title' => 'PlayStation',
                        'short_title' => 'ps',
                        'company' => 'Sony',
                        'order' => 150,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'PlayStation 2',
                        'short_title' => 'ps2',
                        'company' => 'Sony',
                        'order' => 110,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'PlayStation Portable',
                        'short_title' => 'psp',
                        'company' => 'Sony',
                        'order' => 90,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'PlayStation 3',
                        'short_title' => 'ps3',
                        'company' => 'Sony',
                        'order' => 60,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'PlayStation Vita',
                        'short_title' => 'vita',
                        'company' => 'Sony',
                        'order' => 60,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'PlayStation 4',
                        'short_title' => 'ps4',
                        'company' => 'Sony',
                        'order' => 10,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'PlayStation 5',
                        'short_title' => 'ps5',
                        'company' => 'Sony',
                        'order' => 5,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'Game Boy Advance',
                        'short_title' => 'gba',
                        'company' => 'Nintendo',
                        'order' => 140,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'Game Cube',
                        'short_title' => 'gc',
                        'company' => 'Nintendo',
                        'order' => 130,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'Nintendo DS',
                        'short_title' => 'ds',
                        'company' => 'Nintendo',
                        'order' => 100,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'Nintendo 3DS',
                        'short_title' => '3ds',
                        'company' => 'Nintendo',
                        'order' => 100,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'Nintendo Wii',
                        'short_title' => 'wii',
                        'company' => 'Nintendo',
                        'order' => 100,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'Nintendo Wii U',
                        'short_title' => 'wiiu',
                        'company' => 'Nintendo',
                        'order' => 100,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'Nintendo Switch',
                        'short_title' => 'switch',
                        'company' => 'Nintendo',
                        'order' => 100,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'Xbox',
                        'short_title' => 'xbox',
                        'company' => 'Microsoft',
                        'order' => 100,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'Xbox 360',
                        'short_title' => 'x360',
                        'company' => 'Microsoft',
                        'order' => 100,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'Xbox One',
                        'short_title' => 'xone',
                        'company' => 'Microsoft',
                        'order' => 100,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'Xbox Series X',
                        'short_title' => 'xsx',
                        'company' => 'Microsoft',
                        'order' => 100,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'Personal Computer',
                        'short_title' => 'pc',
                        'company' => 'Diversos',
                        'order' => 100,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'MacOs',
                        'short_title' => 'mac',
                        'company' => 'Apple',
                        'order' => 100,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'iOS',
                        'short_title' => 'ios',
                        'company' => 'Apple',
                        'order' => 100,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'Android',
                        'short_title' => 'and',
                        'company' => 'Google',
                        'order' => 100,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'title' => 'Stadia',
                        'short_title' => 'stadia',
                        'company' => 'Google',
                        'order' => 100,
                        'active' => 1,
                    ]
                ];

        DB::table('games_consoles')->insert($data);
    }

}

class SystemMenuTableSeeder extends Seeder 
{
    
    public function run()
    {
        $data = [
                    [
                        'users_id' => 1,
                        'system_modules_id' => 1,
                        'system_menus_parent' => 0,
                        'title' => 'Principal',
                        'icone' => 'fas fa-cookie-bite',
                        'url' => '',
                        'description' => '',
                        'order' => 10,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 1,
                        'system_menus_parent' => 1,
                        'title' => 'Notificações',
                        'icone' => '',
                        'url' => 'notificacoes',
                        'description' => '',
                        'order' => 30,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 1,
                        'system_menus_parent' => 1,
                        'title' => 'Estatísticas',
                        'icone' => '',
                        'url' => 'estatisticas',
                        'description' => '',
                        'order' => 20,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 1,
                        'system_menus_parent' => 1,
                        'title' => 'Dashboard',
                        'icone' => '',
                        'url' => 'dashboard',
                        'description' => '',
                        'order' => 10,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 0,
                        'title' => 'Games',
                        'icone' => 'fas fa-gamepad',
                        'url' => '',
                        'description' => '',
                        'order' => 20,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 5,
                        'title' => 'Gerenciar Games',
                        'icone' => '',
                        'url' => 'games',
                        'description' => '',
                        'order' => 10,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 5,
                        'title' => 'Categorias',
                        'icone' => '',
                        'url' => 'categorias',
                        'description' => '',
                        'order' => 20,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 5,
                        'title' => 'Seriados',
                        'icone' => '',
                        'url' => 'seriados',
                        'description' => '',
                        'order' => 30,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 5,
                        'title' => 'Consoles',
                        'icone' => '',
                        'url' => 'Consoles',
                        'description' => '',
                        'order' => 40,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 5,
                        'title' => 'Empresas',
                        'icone' => '',
                        'url' => 'empresas',
                        'description' => 'Produtores e Distribuidores',
                        'order' => 50,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 5,
                        'title' => 'Análises',
                        'icone' => '',
                        'url' => 'analises',
                        'description' => '',
                        'order' => 60,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 5,
                        'title' => 'Galerias',
                        'icone' => '',
                        'url' => 'galerias-m',
                        'description' => '',
                        'order' => 70,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 12,
                        'title' => 'Gerenciar Galerias',
                        'icone' => '',
                        'url' => 'galerias',
                        'description' => '',
                        'order' => 10,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 12,
                        'title' => 'Tipos de Galerias',
                        'icone' => '',
                        'url' => 'galerias-tipo',
                        'description' => '',
                        'order' => 20,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 5,
                        'title' => 'Soundtracks',
                        'icone' => '',
                        'url' => 'soundtracks',
                        'description' => '',
                        'order' => 80,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 15,
                        'title' => 'Álbuns',
                        'icone' => '',
                        'url' => 'soundtrack-album',
                        'description' => '',
                        'order' => 10,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 15,
                        'title' => 'Trilhas',
                        'icone' => '',
                        'url' => 'soundtrack-trilha',
                        'description' => '',
                        'order' => 20,
                        'active' => 1,
                    ],                    
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 15,
                        'title' => 'Categorias',
                        'icone' => '',
                        'url' => 'soundtrack-categoria',
                        'description' => '',
                        'order' => 30,
                        'active' => 1,
                    ],                    
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 5,
                        'title' => 'Guias',
                        'icone' => '',
                        'url' => 'guias',
                        'description' => '',
                        'order' => 90,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 7,
                        'title' => 'Gerenciar Categorias',
                        'icone' => '',
                        'url' => 'categoria',
                        'description' => '',
                        'order' => 10,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 7,
                        'title' => 'Setores',
                        'icone' => '',
                        'url' => 'categoria-setores',
                        'description' => '',
                        'order' => 20,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Acessórios',
                        'icone' => '',
                        'url' => 'guias-acessorios',
                        'description' => '',
                        'order' => 40,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Personagens',
                        'icone' => '',
                        'url' => 'guias-personagens',
                        'description' => '',
                        'order' => 10,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Armaduras',
                        'icone' => '',
                        'url' => 'guias-armaduras',
                        'description' => '',
                        'order' => 20,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Detonado',
                        'icone' => '',
                        'url' => 'guias-detonado',
                        'description' => '',
                        'order' => 30,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Armas',
                        'icone' => '',
                        'url' => 'guias-armas',
                        'description' => '',
                        'order' => 50,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Summons',
                        'icone' => '',
                        'url' => 'guias-summons-m',
                        'description' => '',
                        'order' => 60,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Itens',
                        'icone' => '',
                        'url' => 'guias-itens-menu',
                        'description' => '',
                        'order' => 70,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Habilidades',
                        'icone' => '',
                        'url' => 'guias-habilidades',
                        'description' => '',
                        'order' => 80,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Habilidades Gerais',
                        'icone' => '',
                        'url' => 'guias-habilidades-gerais-m',
                        'description' => '',
                        'order' => 90,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Inimigos',
                        'icone' => '',
                        'url' => 'guias-inimigos',
                        'description' => '',
                        'order' => 100,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Elementos',
                        'icone' => '',
                        'url' => 'guias-elementos',
                        'description' => '',
                        'order' => 110,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Locais',
                        'icone' => '',
                        'url' => 'guias-locais',
                        'description' => 'Cadastro de Locais',
                        'order' => 120,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Magias',
                        'icone' => '',
                        'url' => 'guias-magias-menu',
                        'description' => '',
                        'order' => 130,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Listagem',
                        'icone' => '',
                        'url' => 'guias-listagem',
                        'description' => '',
                        'order' => 140,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Capa',
                        'icone' => '',
                        'url' => 'guias-capa',
                        'description' => '',
                        'order' => 150,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Conteúdo Dinâmico',
                        'icone' => '',
                        'url' => 'conteudo-dinamico',
                        'description' => '',
                        'order' => 160,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 19,
                        'title' => 'Configurações',
                        'icone' => '',
                        'url' => 'guias-configs',
                        'description' => '',
                        'order' => 170,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 11,
                        'title' => 'Originais',
                        'icone' => '',
                        'url' => 'analises',
                        'description' => '',
                        'order' => 10,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 11,
                        'title' => 'Externas',
                        'icone' => '',
                        'url' => 'analises-externas',
                        'description' => '',
                        'order' => 20,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 11,
                        'title' => 'Gerenciar Sites',
                        'icone' => '',
                        'url' => 'analises-sites',
                        'description' => '',
                        'order' => 30,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 0,
                        'title' => 'Usuários',
                        'icone' => 'fas fa-users',
                        'url' => 'usuarios-m',
                        'description' => 'Usuários do Sistema e Clientes',
                        'order' => 30,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 42,
                        'title' => 'Gerenciar Usuários',
                        'icone' => '',
                        'url' => 'usuarios',
                        'description' => '',
                        'order' => 10,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 0,
                        'title' => 'Notícias',
                        'icone' => 'far fa-newspaper',
                        'url' => 'noticias-m',
                        'description' => '',
                        'order' => 40,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 44,
                        'title' => 'Categorias',
                        'icone' => '',
                        'url' => 'noticias-categorias',
                        'description' => '',
                        'order' => 10,
                        'active' => 1,
                    ],
                    [
                        'users_id' => 1,
                        'system_modules_id' => 4,
                        'system_menus_parent' => 44,
                        'title' => 'Artigos',
                        'icone' => '',
                        'url' => 'noticias',
                        'description' => '',
                        'order' => 20,
                        'active' => 1,
                    ]
                ];

        DB::table('system_menus')->insert($data);
    }

}

class SystemModulesTableSeeder extends Seeder 
{
    
    public function run()
    {
        $data = [
                    [
                        'title'  => 'Nibel',
                        'path'    => 'nibel',
                        'main_color' => 'background: rgb(33,161,157); background: linear-gradient(140deg, rgba(33,161,157,1) 0%, rgba(189,86,252,1) 100%);',
                        'active' => '1',
                    ],
                    [
                        'title'  => 'Sistema',
                        'path'    => 'sistema',
                        'main_color' => 'background: rgb(33,161,157); background: linear-gradient(140deg, rgba(33,161,157,1) 0%, rgba(189,86,252,1) 100%);',
                        'active' => '1',
                    ],
                    [
                        'title'  => 'Usuários',
                        'path'    => 'usuarios',
                        'main_color' => '',
                        'active' => '1',
                    ],
                    [
                        'title'  => 'Games',
                        'path'    => 'games',
                        'main_color' => 'background: rgb(33,128,161); background: linear-gradient(140deg, rgba(33,128,161,1) 0%, rgba(71,210,199,1) 100%);',
                        'active' => '1',
                    ],
                    [
                        'title'  => 'Notícias',
                        'path'    => 'noticias',
                        'main_color' => 'background: rgb(161,50,33); background: linear-gradient(140deg, rgba(161,50,33,1) 0%, rgba(252,184,86,1) 100%);',
                        'active' => '1',
                    ],
                    [
                        'title'  => 'Financeiro',
                        'path'    => 'financeiro',
                        'main_color' => '',
                        'active' => '1',
                    ],
                    [
                        'title'  => 'Relatórios',
                        'path'    => 'relatorios',
                        'main_color' => '',
                        'active' => '1',
                    ],
                    [
                        'title'  => 'Estúdio',
                        'path'    => 'estudio',
                        'main_color' => '',
                        'active' => '1',
                    ],
                    [
                        'title'  => 'Biblioteca',
                        'path'    => 'biblioteca',
                        'main_color' => 'background: rgb(204,35,52); background: linear-gradient(140deg, rgba(204,35,52,1) 0%, rgba(153,60,209,1) 100%);',
                        'active' => '1',
                    ]
                ];

        DB::table('system_modules')->insert($data);
    }

}

class SystemUsersTableSeeder extends Seeder 
{
    
    public function run()
    {
        $data = [
                    [
                        'title' => 'Root',
                    ],
                    [
                        'title' => 'Editor',
                    ],
                    [
                        'title' => 'Comum',
                    ]
                ];

        DB::table('system_users')->insert($data);
    }

}
