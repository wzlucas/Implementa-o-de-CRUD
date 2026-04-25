<?php

namespace app\controllers;

use app\core\Controller;
use app\models\Montadora;
use app\services\MontadoraService;

class MontadoraController extends Controller
{
    private MontadoraService $service;

    public function __construct()
    {
        $this->service = new MontadoraService();
    }

    // Listar todas as montadoras (acesso público)
    public function listarTodos()
    {
        $data['lista'] = $this->service->getMontadoras();
        $this->view('montadoras/montadoras_list', $data);
    }

    // Ver detalhes de uma montadora (acesso público)
    public function verMontadora()
    {
        if (!isset($_GET['id'])) {
            $this->redirect(URL_BASE . '/montadoras');
        }

        $id = $_GET['id'];
        $data['montadora'] = $this->service->getMontadora($id);

        $this->view('montadoras/montadoras_show', $data);
    }

    // Formulário de criação (restrito a usuários autenticados)
    public function criar()
    {
        $this->autenticacaoRequired();
        $this->view('montadoras/montadoras_create', []);
    }

    // Salvar nova montadora (restrito a admin)
    public function salvar()
    {
        $this->adminRequired();

        $montadora = new Montadora();
        $montadora->setNome($_POST['nome']);
        $montadora->setPais($_POST['pais']);
        $montadora->setAnoFundacao((int)$_POST['anoFundacao']);
        $montadora->setWebsite($_POST['website'] ?? null);
        $montadora->setLogo($_POST['logo'] ?? null);

        // Validações
        $erros = $montadora->validar();
        if (!empty($erros)) {
            $data['erros'] = $erros;
            $this->view('montadoras/montadoras_create', $data);
            return;
        }

        // Regra de negócio: impedir duplicados
        if ($this->service->existeNomeDuplicado($montadora->getNome())) {
            $data['erros'] = ["Já existe uma montadora com este nome."];
            $this->view('montadoras/montadoras_create', $data);
            return;
        }

        $this->service->saveMontadora($montadora);
        $this->redirect(URL_BASE . '/montadoras');
    }

    // Editar montadora existente (restrito a admin)
    public function editar()
    {
        $this->adminRequired();

        if (!isset($_GET['id'])) {
            $this->redirect(URL_BASE . '/montadoras');
        }

        $id = $_GET['id'];
        $data['montadora'] = $this->service->getMontadora($id);

        $this->view('montadoras/montadoras_edit', $data);
    }

    public function atualizar()
    {
        $this->adminRequired();

        $montadora = new Montadora();
        $montadora->setId((int)$_POST['id']);
        $montadora->setNome($_POST['nome']);
        $montadora->setPais($_POST['pais']);
        $montadora->setAnoFundacao((int)$_POST['anoFundacao']);
        $montadora->setWebsite($_POST['website'] ?? null);
        $montadora->setLogo($_POST['logo'] ?? null);

        $erros = $montadora->validar();
        if (!empty($erros)) {
            $data['erros'] = $erros;
            $data['montadora'] = $montadora;
            $this->view('montadoras/montadoras_edit', $data);
            return;
        }

        if ($this->service->existeNomeDuplicado($montadora->getNome(), $montadora->getId())) {
            $data['erros'] = ["Já existe uma montadora com este nome."];
            $data['montadora'] = $montadora;
            $this->view('montadoras/montadoras_edit', $data);
            return;
        }

        $this->service->updateMontadora($montadora);
        $this->redirect(URL_BASE . '/montadoras');
    }

    // Excluir montadora (restrito a admin)
    public function excluir()
    {
        $this->adminRequired();

        if (!isset($_GET['id'])) {
            $this->redirect(URL_BASE . '/montadoras');
        }

        $id = $_GET['id'];
        $this->service->deleteMontadora($id);

        $this->redirect(URL_BASE . '/montadoras');
    }
}
