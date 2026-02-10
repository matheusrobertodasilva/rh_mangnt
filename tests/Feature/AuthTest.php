<?php

it('display the login pahe when not logged in', function(){

    // verifica, no contexto do fortify, se ao entrar na pagina inicial, vai ser
    // redirecionada a pagina de login

    $result = $this->get('/')->assertRedirect('/login');

    // verificar se o resultado é 302
    expect($result->status())->toBe(302);

    // verifica se a rota de login é acessivel com status 200
    expect($this->get('/login')->status())->toBe(200);

    // verifica se página de login contem o texto "Esqueceu a sua senha?"
    expect($this->get('/login')->content())->toContain("Esqueceu a sua senha?");

});
