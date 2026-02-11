<?php

it('testes is an admin user can see the RH users page',function(){

    // criar o admin
    addAdminUser();

    // efetuar login com o admin
    auth()->loginUsingId(1);

    //verificar se acede com sucesso á pagina de Rh users
    expect($this->get('/rh-users')->status())->toBe(200);

});
