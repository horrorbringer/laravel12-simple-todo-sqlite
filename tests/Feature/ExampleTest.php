<?php

test('the todo create page returns a successful response', function () {
    $this->withoutVite();

    $response = $this->get('/todos/create');

    $response->assertStatus(200);
});
