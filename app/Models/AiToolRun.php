<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiToolRun extends Model
{
    protected $fillable = [
        'ai_tool_id',
        'customer_id',
        'inputs',
        'output',
        'status',
        'provider',
    ];

    protected function casts(): array
    {
        return [
            'inputs' => 'array',
        ];
    }

    public function tool()
    {
        return $this->belongsTo(AiTool::class, 'ai_tool_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
