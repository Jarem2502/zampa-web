<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Campos que permitimos llenar masivamente
    protected $fillable = [
        'user_id',
        'tipo_pedido',
        'table_id',
        'fecha_reserva',
        'hora_reserva',
        'total',
        'metodo_pago',
        'comprobante_path',
        'estado',
        'tiempo_estimado',
        'productos'
    ];

    // Magia de Laravel: Convierte el JSON de productos en un Array automáticamente
    protected $casts = [
        'productos' => 'array',
        'fecha_reserva' => 'date',
    ];

    /**
     * Relación: Un pedido pertenece a un usuario (cliente)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación: Un pedido puede tener una mesa asignada
     */
    public function table()
    {
        return $this->belongsTo(Table::class);
    }
}