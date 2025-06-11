<?php

class AuthCest
{
    public function loginComSucesso(ApiTester $I)
    {
        $I->sendPOST('auth/login', [
            'email' => 'danilsonmmoreno@gmail.com',
            'senha' => 'danill'
        ]);

        $I->seeResponseCodeIs(200);
        $I->seeResponseIsJson();
        $I->seeResponseContainsJson(['email' => 'danilsonmmoreno@gmail.com']);
        $I->seeResponseMatchesJsonType([
            'token' => 'string',
            'nome'  => 'string',
            'email' => 'string',
        ]);
    }

    public function loginComErro(ApiTester $I)
    {
        $I->sendPOST('auth/login', [
            'email' => 'naoexiste@teste.com',
            'senha' => 'errada'
        ]);

        $I->seeResponseCodeIs(401);
        $I->seeResponseContainsJson(['erro' => 'Credenciais inválidas ou acesso negado.']);
    }
}
