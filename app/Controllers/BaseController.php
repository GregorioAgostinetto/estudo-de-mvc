<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;

class ChamadoController extends BaseController
{
    private Chamado $chamadoModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->chamadoModel = new Chamado();
    }

    public function index(): void
    {
        $chamados = $this->chamadoModel->listarTodos();
        $erro = $_SESSION['erro'] ?? null;
        $sucesso = $_SESSION['sucesso'] ?? null;
        unset($_SESSION['erro'], $_SESSION['sucesso']);

        $this->render('chamados/index', [
            'chamados' => $chamados,
            'erro' => $erro,
            'sucesso' => $sucesso,
        ]);
    }

    public function listar(): void
    {
        $lista = $this->chamadoModel->listarTodos();
        $this->jsonResponse($lista, 200);
    }

    public function apiListar(): void
    {
        $lista = $this->chamadoModel->listarTodos();
        $this->jsonResponse($lista, 200);
    }

    public function filtrar(string $status): void
    {
        $statusDecodificado = urldecode($status);
        $lista = $this->chamadoModel->listarPorStatus($statusDecodificado);
        $this->jsonResponse($lista, 200);
    }

    public function criar(): void
    {
        echo "<h2>LogiTech Sistemas - Formulário de Novo Chamado</h2>";
    }

    public function exibir(string $id = '0'): void
    {
        echo "<h2>Detalhes do Chamado Técnico #{$id}</h2>";
    }

    public function editar(string $id = '0'): void
    {
        $idInt = (int) $id;
        $chamado = $this->chamadoModel->buscarPorId($idInt);

        if (!$chamado) {
            $_SESSION['erro'] = 'Chamado não encontrado';
            $this->redirect('/chamado/index');
        }

        $this->render('chamados/editar', ['chamado' => $chamado]);
    }

    public function atualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            $_SESSION['erro'] = 'Método não permitido. Utilize POST.';
            $this->redirect('/chamado/index');
        }

        $id = (int) ($_POST['id'] ?? 0);
        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));
        $status = trim((string) ($_POST['status'] ?? 'Aberto'));
        $tecnicoId = isset($_POST['tecnico_id']) && $_POST['tecnico_id'] !== ''
            ? (int) $_POST['tecnico_id']
            : null;

        $statusPermitidos = ['Aberto', 'Em Andamento', 'Concluido'];

        if ($id <= 0 || $titulo === '' || $descricao === '' || !in_array($status, $statusPermitidos, true)) {
            $_SESSION['erro'] = 'Dados inválidos para atualização do chamado.';
            $this->redirect($id > 0 ? "/chamado/editar/{$id}" : '/chamado/index');
        }

        // Regra de Negócio: consulta o registro atual no banco antes de atualizar
        $chamadoAtual = $this->chamadoModel->buscarPorId($id);
        if (!$chamadoAtual) {
            $_SESSION['erro'] = 'Chamado não encontrado';
            $this->redirect('/chamado/index');
        }

        if (($chamadoAtual['status'] ?? '') === 'Concluido' && ($chamadoAtual['prioridade'] ?? '') !== $prioridade) {
            $_SESSION['erro'] = 'Chamado com status Concluido não pode ter sua prioridade alterada para fins de auditoria.';
            $this->redirect("/chamado/editar/{$id}");
        }

        $this->chamadoModel->atualizar($id, $titulo, $descricao, $prioridade, $status, $tecnicoId);
        $_SESSION['sucesso'] = 'Chamado atualizado com sucesso!';
        $this->redirect('/chamado/index');
    }

    public function excluir(string $id = '0'): void
    {
        $idInt = (int) $id;
        $chamadoAtual = $this->chamadoModel->buscarPorId($idInt);

        if (!$chamadoAtual) {
            $_SESSION['erro'] = 'Chamado não encontrado';
            $this->redirect('/chamado/index');
        }

        // Regra de Negócio: bloqueia exclusão de chamados concluídos
        if (($chamadoAtual['status'] ?? '') === 'Concluido') {
            $_SESSION['erro'] = 'Operação bloqueada: um chamado com status Concluido não pode ser excluído do sistema para fins de auditoria.';
            $this->redirect('/chamado/index');
        }

        $this->chamadoModel->excluir($idInt);
        $_SESSION['sucesso'] = 'Chamado excluído com sucesso!';
        $this->redirect('/chamado/index');
    }
}