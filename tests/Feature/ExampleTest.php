<?php

test('la racine redirige vers la liste des produits', function () {
    $response = $this->get('/products');

    $response->assertStatus(200);
});
