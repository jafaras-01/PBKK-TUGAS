<?php

test('halaman /halo menampilkan teks Halo, bro', function () {
    $response = $this->get('/halo');

    $response->assertOk();
    $response->assertSee('Halo, bro');
});

test('halaman /halo-juga menampilkan teks HALO BRO', function () {
    $response = $this->get('/halo-juga');

    $response->assertOk();
    $response->assertSee('HALO BRO');
});
