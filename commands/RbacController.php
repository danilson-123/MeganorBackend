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

        // Papéis
        $cliente = $auth->createRole('cliente');
        $clienteProf = $auth->createRole('cliente_profissional');
        $secretario = $auth->createRole('secretario');
        $gerente = $auth->createRole('gerente');

        $auth->add($cliente);
        $auth->add($clienteProf);
        $auth->add($secretario);
        $auth->add($gerente);

        // Permissões antes da herança
        $this->permissoesCliente($auth, $cliente);
        $this->permissoesSecretario($auth, $secretario);
        $this->permissoesGerente($auth, $gerente);

        // Herança
        $auth->addChild($secretario, $cliente);
        $auth->addChild($gerente, $secretario);  
         $auth->addChild($clienteProf, $cliente);

        echo "RBAC configurado com sucesso.\n";
    }

    private function adicionarPermissoes(array $nomes, $auth, $role)
    {
        foreach ($nomes as $nome) {
            if (!$auth->getPermission($nome)) {
                $perm = $auth->createPermission($nome);
                $perm->description = $nome;
                $auth->add($perm);
            } else {
                $perm = $auth->getPermission($nome);
            }
            $auth->addChild($role, $perm);
        }
    }

    private function permissoesCliente($auth, $role)
    {
        $this->adicionarPermissoes([
            'site/login', 'site/registro',
            'produto/index', 'produto/view',
            'carrinho/index', 'carrinho/create', 'carrinho/delete',
            'pedido/index', 'pedido/view', 'pedido/create',
            'avaliacao/index', 'avaliacao/create', 'avaliacao/view',
            'mensagem/create', 'mensagem/index', 'mensagem/view',
            'notificacao/index', 'notificacao/view',
            'endereco/index', 'endereco/create', 'endereco/update', 'endereco/delete', 'endereco/view',
            'itemcarrinho/index', 'itemcarrinho/create', 'itemcarrinho/update', 'itemcarrinho/delete', 'itemcarrinho/view',
            'itempedido/index', 'itempedido/view',
            'variacaoproduto/index', 'variacaoproduto/view',
            'categoria/publica',
            'categoria/produtos-por-categoria',

        ], $auth, $role);
    }

    private function permissoesSecretario($auth, $role)
    {
        $this->adicionarPermissoes([
            'categoria/index', 'categoria/view', 'categoria/create', 'categoria/update', 'categoria/delete',
            'produto/index', 'produto/view', 'produto/create', 'produto/update', 'produto/delete',
            'pedido/index', 'pedido/view', 'pedido/create', 'pedido/update', 'pedido/delete',
            'cliente/index', 'cliente/view',
            'avaliacao/index', 'avaliacao/view', 'avaliacao/update',
            'notificacao/index', 'notificacao/view', 'notificacao/create', 'notificacao/update', 'notificacao/delete',
            'mensagem/index', 'mensagem/view', 'mensagem/create', 'mensagem/update', 'mensagem/delete',
            'instalacao/index', 'instalacao/view', 'instalacao/create', 'instalacao/update',
            'funcionario/index', 'funcionario/view',
            'variacaoproduto/index', 'variacaoproduto/view',
            'logalteracoes/index', 'logalteracoes/view',
            'configuracao/index',
        ], $auth, $role);
    }

    private function permissoesGerente($auth, $role)
    {
        $this->adicionarPermissoes([
            'funcionario/create', 'funcionario/update', 'funcionario/delete',
            'cliente/create', 'cliente/update', 'cliente/delete',
            'instalacao/create', 'instalacao/delete',
            'permissao/index', 'permissao/create', 'permissao/update', 'permissao/delete', 'permissao/view',
            'logalteracoes/create', 'logalteracoes/update', 'logalteracoes/delete',
            'configuracao/envio', 'configuracao/pagamento',
        ], $auth, $role);
    }
}
