<?php

return [
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser texto.',
    'email' => 'El campo :attribute debe ser un correo válido.',
    'unique' => 'El valor de :attribute ya está registrado.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'integer' => 'El campo :attribute debe ser un número entero.',
    'regex' => 'El formato de :attribute no es válido.',
    'date_format' => 'El formato de :attribute no es válido.',
    'in' => 'El valor seleccionado para :attribute no es válido.',
    'max' => [
        'string' => 'El campo :attribute no debe superar :max caracteres.',
        'numeric' => 'El campo :attribute no debe superar :max.',
    ],
    'min' => [
        'string' => 'El campo :attribute debe tener al menos :min caracteres.',
        'numeric' => 'El campo :attribute debe ser al menos :min.',
    ],
    'attributes' => [
        'name' => 'nombre', 'email' => 'correo', 'password' => 'contraseña',
        'household' => 'nombre del hogar', 'amount' => 'monto',
        'occurred_on' => 'fecha', 'user_id' => 'integrante',
        'type' => 'tipo', 'category' => 'categoría', 'month' => 'mes',
        'description' => 'descripción',
    ],
];
