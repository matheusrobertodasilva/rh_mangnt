<?php

it('testes is an admin user can see the RH users page',function(){

    // criar o admin
    addAdminUser();

    // efetuar login com o admin
    auth()->loginUsingId(1);

    //verificar se acede com sucesso á pagina de Rh users
    expect($this->get('/rh-users')->status())->toBe(200);

});

it('tests if is not possible to access the home page without logged user', function(){

    // verifica se é possivel aceder à home page
    expect($this->get('/home')->status())->toBe(302);

    // ou
    expect($this->get('/home')->status())->not()->toBe(200);

});

it('tests if user logged in can access to the login page', function(){

    // adcionar admin a base de dados
    addAdminUser();

    // login automático
    auth()->loginUsingId(1);

    expect($this->get('/login')->status())->not()->toBe(200);

});

it('tests if user logged in can access to the recover password page', function(){

    // adcionar admin a base de dados
    addAdminUser();

    // login automático
    auth()->loginUsingId(1);

    expect($this->get('/forgot-password')->status())->not()->toBe(200);

});
