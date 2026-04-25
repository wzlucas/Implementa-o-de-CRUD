<?php

require_once __DIR__ . '/../app/core/Autoload.php';
require_once __DIR__ . '/../app/config/Config.php';

use app\core\Router;

$router = new Router();

// Rotas públicas
$router->get('/', 'MontadoraController@listarTodos');
$router->get('/montadoras', 'MontadoraController@listarTodos');
$router->get('/montadoras/verMontadora', 'MontadoraController@verMontadora');
$router->get('/login', 'AutenticacaoController@login');
$router->post('/logar', 'AutenticacaoController@logar');

// Rotas protegidas (Montadoras)
$router->get('/montadoras/criar', 'MontadoraController@criar');
$router->post('/montadoras/salvar', 'MontadoraController@salvar');
$router->get('/montadoras/editar', 'MontadoraController@editar');
$router->post('/montadoras/atualizar', 'MontadoraController@atualizar');
$router->get('/montadoras/excluir', 'MontadoraController@excluir');

// Rotas de Usuários (CRUD completo)
$router->get('/usuarios', 'UsuarioController@index');
$router->get('/usuarios/cadastrar', 'UsuarioController@cadastrar');
$router->post('/usuarios/salvar', 'UsuarioController@salvar');
$router->get('/usuarios/editar', 'UsuarioController@editar');
$router->post('/usuarios/atualizar', 'UsuarioController@atualizar');
$router->get('/usuarios/excluir', 'UsuarioController@excluir');

$router->run();
