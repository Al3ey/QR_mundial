<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EquiposMundial2026Seeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('ligas')->updateOrInsert(
            ['nombre' => 'Copa Mundial 2026'],
            [
                'descripcion' => 'Torneo internacional de selecciones nacionales de fútbol 2026.',
                'fecha_inicio' => '2026-06-11',
                'fecha_fin' => '2026-07-19',
                'estado' => 'activa',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        $idLiga = DB::table('ligas')
            ->where('nombre', 'Copa Mundial 2026')
            ->value('id_liga');

        $equipos = [
            // Grupo A
            ['nombre' => 'México', 'codigo_fifa' => 'MEX', 'bandera' => '🇲🇽'],
            ['nombre' => 'Sudáfrica', 'codigo_fifa' => 'RSA', 'bandera' => '🇿🇦'],
            ['nombre' => 'Corea del Sur', 'codigo_fifa' => 'KOR', 'bandera' => '🇰🇷'],
            ['nombre' => 'Chequia', 'codigo_fifa' => 'CZE', 'bandera' => '🇨🇿'],

            // Grupo B
            ['nombre' => 'Canadá', 'codigo_fifa' => 'CAN', 'bandera' => '🇨🇦'],
            ['nombre' => 'Bosnia y Herzegovina', 'codigo_fifa' => 'BIH', 'bandera' => '🇧🇦'],
            ['nombre' => 'Qatar', 'codigo_fifa' => 'QAT', 'bandera' => '🇶🇦'],
            ['nombre' => 'Suiza', 'codigo_fifa' => 'SUI', 'bandera' => '🇨🇭'],

            // Grupo C
            ['nombre' => 'Brasil', 'codigo_fifa' => 'BRA', 'bandera' => '🇧🇷'],
            ['nombre' => 'Marruecos', 'codigo_fifa' => 'MAR', 'bandera' => '🇲🇦'],
            ['nombre' => 'Haití', 'codigo_fifa' => 'HAI', 'bandera' => '🇭🇹'],
            ['nombre' => 'Escocia', 'codigo_fifa' => 'SCO', 'bandera' => '🏴󠁧󠁢󠁳󠁣󠁴󠁿'],

            // Grupo D
            ['nombre' => 'Estados Unidos', 'codigo_fifa' => 'USA', 'bandera' => '🇺🇸'],
            ['nombre' => 'Paraguay', 'codigo_fifa' => 'PAR', 'bandera' => '🇵🇾'],
            ['nombre' => 'Australia', 'codigo_fifa' => 'AUS', 'bandera' => '🇦🇺'],
            ['nombre' => 'Turquía', 'codigo_fifa' => 'TUR', 'bandera' => '🇹🇷'],

            // Grupo E
            ['nombre' => 'Alemania', 'codigo_fifa' => 'GER', 'bandera' => '🇩🇪'],
            ['nombre' => 'Curazao', 'codigo_fifa' => 'CUW', 'bandera' => '🇨🇼'],
            ['nombre' => 'Costa de Marfil', 'codigo_fifa' => 'CIV', 'bandera' => '🇨🇮'],
            ['nombre' => 'Ecuador', 'codigo_fifa' => 'ECU', 'bandera' => '🇪🇨'],

            // Grupo F
            ['nombre' => 'Países Bajos', 'codigo_fifa' => 'NED', 'bandera' => '🇳🇱'],
            ['nombre' => 'Japón', 'codigo_fifa' => 'JPN', 'bandera' => '🇯🇵'],
            ['nombre' => 'Suecia', 'codigo_fifa' => 'SWE', 'bandera' => '🇸🇪'],
            ['nombre' => 'Túnez', 'codigo_fifa' => 'TUN', 'bandera' => '🇹🇳'],

            // Grupo G
            ['nombre' => 'Bélgica', 'codigo_fifa' => 'BEL', 'bandera' => '🇧🇪'],
            ['nombre' => 'Egipto', 'codigo_fifa' => 'EGY', 'bandera' => '🇪🇬'],
            ['nombre' => 'Irán', 'codigo_fifa' => 'IRN', 'bandera' => '🇮🇷'],
            ['nombre' => 'Nueva Zelanda', 'codigo_fifa' => 'NZL', 'bandera' => '🇳🇿'],

            // Grupo H
            ['nombre' => 'España', 'codigo_fifa' => 'ESP', 'bandera' => '🇪🇸'],
            ['nombre' => 'Cabo Verde', 'codigo_fifa' => 'CPV', 'bandera' => '🇨🇻'],
            ['nombre' => 'Arabia Saudita', 'codigo_fifa' => 'KSA', 'bandera' => '🇸🇦'],
            ['nombre' => 'Uruguay', 'codigo_fifa' => 'URU', 'bandera' => '🇺🇾'],

            // Grupo I
            ['nombre' => 'Francia', 'codigo_fifa' => 'FRA', 'bandera' => '🇫🇷'],
            ['nombre' => 'Senegal', 'codigo_fifa' => 'SEN', 'bandera' => '🇸🇳'],
            ['nombre' => 'Irak', 'codigo_fifa' => 'IRQ', 'bandera' => '🇮🇶'],
            ['nombre' => 'Noruega', 'codigo_fifa' => 'NOR', 'bandera' => '🇳🇴'],

            // Grupo J
            ['nombre' => 'Argentina', 'codigo_fifa' => 'ARG', 'bandera' => '🇦🇷'],
            ['nombre' => 'Argelia', 'codigo_fifa' => 'ALG', 'bandera' => '🇩🇿'],
            ['nombre' => 'Austria', 'codigo_fifa' => 'AUT', 'bandera' => '🇦🇹'],
            ['nombre' => 'Jordania', 'codigo_fifa' => 'JOR', 'bandera' => '🇯🇴'],

            // Grupo K
            ['nombre' => 'Portugal', 'codigo_fifa' => 'POR', 'bandera' => '🇵🇹'],
            ['nombre' => 'RD Congo', 'codigo_fifa' => 'COD', 'bandera' => '🇨🇩'],
            ['nombre' => 'Uzbekistán', 'codigo_fifa' => 'UZB', 'bandera' => '🇺🇿'],
            ['nombre' => 'Colombia', 'codigo_fifa' => 'COL', 'bandera' => '🇨🇴'],

            // Grupo L
            ['nombre' => 'Inglaterra', 'codigo_fifa' => 'ENG', 'bandera' => '🏴󠁧󠁢󠁥󠁮󠁧󠁿'],
            ['nombre' => 'Croacia', 'codigo_fifa' => 'CRO', 'bandera' => '🇭🇷'],
            ['nombre' => 'Ghana', 'codigo_fifa' => 'GHA', 'bandera' => '🇬🇭'],
            ['nombre' => 'Panamá', 'codigo_fifa' => 'PAN', 'bandera' => '🇵🇦'],
        ];

        foreach ($equipos as $equipo) {
            DB::table('equipos')->updateOrInsert(
                ['codigo_fifa' => $equipo['codigo_fifa']],
                [
                    'nombre' => $equipo['nombre'],
                    'bandera' => $equipo['bandera'],
                    'estado' => 'activo',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $idEquipo = DB::table('equipos')
                ->where('codigo_fifa', $equipo['codigo_fifa'])
                ->value('id_equipo');

            DB::table('equipo_ligas')->updateOrInsert(
                [
                    'id_equipo' => $idEquipo,
                    'id_liga' => $idLiga,
                ],
                [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}