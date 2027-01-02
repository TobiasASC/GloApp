<?php

test('guests can view the topics page with cefr level and general topic cards in order', function () {
    $response = $this->get(route('topics.index'));

    $response->assertOk()
        ->assertSeeInOrder([
            'Nivel CEFR',
            'A1',
            'A2',
            'B1',
            'B2',
            'C1',
            'C2',
            'General',
            'Cuerpo humano',
            'Emociones',
            'Personas',
            'Cultura general',
            'Animales',
            'Objetos',
            'Clima',
            'Lugares',
            'Expresiones',
            'Vida cotidiana',
            'Trabajo y Tech',
            'Viajes',
        ])
        ->assertSee('Navegación principal');
});
