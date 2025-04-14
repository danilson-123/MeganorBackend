<?php
namespace app\commands;

use Yii;
use yii\console\Controller;

class RbacController extends Controller
{
    public function actionInit()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();
    
        // Criar papéis
        $cliente = $auth->createRole('cliente');
        $secretario = $auth->createRole('secretario');
        $gerente = $auth->createRole('gerente');
    
        $auth->add($cliente);
        $auth->add($secretario);
        $auth->add($gerente);
    
        // Criar permissões ANTES da herança
        $this->criarPermissoesCliente($auth, $cliente);
        $this->criarPermissoesSecretario($auth, $secretario);
        $this->criarPermissoesGerente($auth, $gerente);
    
        // Herança DEPOIS das permissões
        $auth->addChild($secretario, $cliente);
        $auth->addChild($gerente, $secretario);
    
        echo "RBAC configurado com sucesso.\n";
    }
    

    private function criarPermissoesCliente($auth, $role)
    {
        $permissoes = [
            'site/login', 'site/registro',
            'produto/index', 'produto/view',
            'carrinho/index', 'carrinho/create', 'carrinho/delete',
            'pedido/index', 'pedido/view', 'pedido/create',
            'avaliacao/index', 'avaliacao/create', 'avaliacao/view',
            'mensagem/create', 'mensagem/index', 'mensagem/view',
            'notificacao/index', 'notificacao/view',
            'endereco/index', 'endereco/create', 'endereco/update', 'endereco/delete', 'endereco/view',
            'itemcarrinho/index', 'itemcarrinho/create', 'itemcarrinho/update', 'itemcarrinho/delete', 'itemcarrinho/view',
            'itempedido/index', 'itempedido/view'
        ];

        foreach ($permissoes as $nome) {
            $this->criarEAdicionar($auth, $nome, $role);
        }
    }

    private function criarPermissoesSecretario($auth, $role)
    {
        $permissoes = [
            'categoria/*', 'produto/*',
            'pedido/*',
            'cliente/index', 'cliente/view',
            'notificacao/*', 'mensagem/*',
            'avaliacao/index', 'avaliacao/view', 'avaliacao/update',
            'instalacao/index', 'instalacao/view', 'instalacao/create', 'instalacao/update',
            'funcionario/index', 'funcionario/view',
            'variacaoproduto/index', 'variacaoproduto/view',
            'estatistica/index'
        ];

        foreach ($permissoes as $nome) {
            $this->criarEAdicionar($auth, $nome, $role);
        }
    }

    private function criarPermissoesGerente($auth, $role)
    {
        $permissoes = [
            'user/*',
            'permissao/*',
            'logalteracoes/*',
            'funcionario/*',
            'cliente/*',
            'instalacao/*',
            'configuracao/*',
            'dashboard/index'
        ];

        foreach ($permissoes as $nome) {
            $this->criarEAdicionar($auth, $nome, $role);
        }
    }

    private function criarEAdicionar($auth, $name, $role)
    {
        if (!$auth->getPermission($name)) {
            $perm = $auth->createPermission($name);
            $perm->description = $name;
            $auth->add($perm);
        } else {
            $perm = $auth->getPermission($name);
        }

        $auth->addChild($role, $perm);
    }
}
