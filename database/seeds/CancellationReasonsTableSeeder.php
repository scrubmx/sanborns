<?php

use Illuminate\Database\Seeder;
use App\Models\CancellationReason;

class CancellationReasonsTableSeeder extends Seeder
{
    /**
     * @var array
     */
    protected $reasons = [
        ['title' => 'No tiene para pagar', 'body' => ''],
        ['title' => 'No se le pudo cobrar al usuario.', 'body' => ''],
        ['title' => 'No cumplieron mis expectativas.', 'body' => ''],
        ['title' => 'No le interesan los beneficios.', 'body' => ''],
        ['title' => 'No entienden cómo funciona.', 'body' => ''],
        ['title' => 'Esta inscrito por error.', 'body' => ''],
        ['title' => 'Me inscribieron sin mi autorización.', 'body' => ''],
    ];

    /**
     * Run the resource table seed.
     *
     * @return void
     */
    public function run()
    {
        foreach ($this->reasons as $reason) {
            CancellationReason::create($reason);
        }
    }
}
