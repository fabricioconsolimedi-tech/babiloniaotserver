<?php
$config['menu_default_links_color'] = '#3a2a15';

// Categorias do menu lateral (max 7 no estilo kathrine)
$config['menu_categories'] = [
	MENU_CATEGORY_NEWS => ['id' => 'news', 'name' => 'Notícias'],
	MENU_CATEGORY_LIBRARY => ['id' => 'library', 'name' => 'Biblioteca'],
	MENU_CATEGORY_COMMUNITY => ['id' => 'community', 'name' => 'Comunidade'],
	MENU_CATEGORY_SHOP => ['id' => 'shops', 'name' => 'Loja'],
];

$config['menus'] = require __DIR__ . '/menus.php';

// Nomes de vocacao extras so para EXIBICAO (ranking, pagina do char). O Canary ja tem Monk.
if (isset($config['vocations']) && is_array($config['vocations'])) {
	$config['vocations'][0]  = 'Sem Vocação';
	$config['vocations'][9]  = 'Monk';
	$config['vocations'][10] = 'Exalted Monk';
}

// CRIACAO DE PERSONAGEM — pegada "sofrida desde o level 1":
// todo char novo nasce SEM vocacao, level baixo, em Dawnport. O player escolhe a vocacao
// DENTRO do jogo (trial de Dawnport, Monk incluido) ao chegar no level 8 e sair da cidade.
// Como ha um unico sample, o seletor de vocacao e o de cidade somem sozinhos na tela.
$config['character_samples'] = [0 => 'Rook Noob 1'];
$config['character_towns']   = ['1']; // 1 = Dawnport Tutorial
