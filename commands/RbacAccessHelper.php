<?php
namespace app\components;

use Yii;
use yii\base\Component;
use app\models\Funcionario;
use app\models\Cliente;

class RbacAccessHelper extends Component
{
    public function getUserRole()
    {
        $identity = Yii::$app->user->identity;

        if ($identity instanceof Funcionario) {
            if ($identity->perfil === 'gerente') {
                return 'gerente';
            } elseif ($identity->perfil === 'secretario') {
                return 'secretario';
            }
        }

        if ($identity instanceof Cliente) {
            return 'cliente';
        }

        return null;
    }
}
