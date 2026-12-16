
<?php
declare(strict_types=1);

/**
 * Valida la cantidad de productos solicitados
 * y comprueba la disponibilidad del inventario.
 */
function validarPedido(int $cantidad, int $stock): array
{
    if ($cantidad <= 0) {
        return [
            'valido' => false,
            'mensaje' => 'La cantidad debe ser mayor que cero.'
        ];
    }

    if ($stock < 0) {
        return [
            'valido' => false,
            'mensaje' => 'El stock no puede ser negativo.'
        ];
    }

    if ($cantidad > $stock) {
        return [
            'valido' => false,
            'mensaje' => 'Stock insuficiente para realizar el pedido.'
        ];
    }

    return [
        'valido' => true,
        'mensaje' => 'Pedido validado correctamente.'
    ];
}
