<?php

test('the application returns a successful response or redirect', function () {
    $response = $this->get('/');

    $response->assertStatus(302);
});
