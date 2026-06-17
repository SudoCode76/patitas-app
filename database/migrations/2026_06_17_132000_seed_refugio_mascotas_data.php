<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            'usuarios_id_usuario_seq',
            'departamentos_id_departamento_seq',
            'adoptantes_id_adoptante_seq',
            'razas_id_raza_seq',
            'animales_id_animal_seq',
            'fotos_animales_id_foto_seq',
            'solicitudes_adopcion_id_solicitud_seq',
            'seguimientos_id_seguimiento_seq',
        ] as $sequence) {
            DB::statement("ALTER SEQUENCE {$sequence} RESTART WITH 1");
        }

        DB::table('usuarios')->insert([
            ['correo' => 'admin@refugio.com', 'contrasena' => '12345678', 'rol' => 'administrador', 'activo' => true],
            ['correo' => 'maria.garcia@example.com', 'contrasena' => '12345678', 'rol' => 'adoptante', 'activo' => true],
            ['correo' => 'juan.perez@example.com', 'contrasena' => '12345678', 'rol' => 'adoptante', 'activo' => true],
            ['correo' => 'laura.martinez@example.com', 'contrasena' => '12345678', 'rol' => 'adoptante', 'activo' => true],
            ['correo' => 'carlos.rodriguez@example.com', 'contrasena' => '12345678', 'rol' => 'adoptante', 'activo' => false],
            ['correo' => 'sofia.lopez@example.com', 'contrasena' => '12345678', 'rol' => 'adoptante', 'activo' => true],
        ]);

        DB::table('departamentos')->insert([
            ['nombre' => 'La Paz', 'provincia' => 'Pedro Domingo Murillo', 'ubicacion_gps' => '-16.4897,-68.1193'],
            ['nombre' => 'Santa Cruz', 'provincia' => 'Andrés Ibáñez', 'ubicacion_gps' => '-17.7892,-63.1972'],
            ['nombre' => 'Cochabamba', 'provincia' => 'Cercado', 'ubicacion_gps' => '-17.3841,-66.1667'],
            ['nombre' => 'Oruro', 'provincia' => 'Cercado', 'ubicacion_gps' => '-17.9833,-67.1500'],
            ['nombre' => 'Potosí', 'provincia' => 'Tomas Frías', 'ubicacion_gps' => '-19.5833,-65.7500'],
            ['nombre' => 'Tarija', 'provincia' => 'Cercado', 'ubicacion_gps' => '-21.5333,-64.7333'],
            ['nombre' => 'Chuquisaca', 'provincia' => 'Oropeza', 'ubicacion_gps' => '-19.0500,-65.2500'],
            ['nombre' => 'Beni', 'provincia' => 'Cercado', 'ubicacion_gps' => '-14.8333,-64.9000'],
            ['nombre' => 'Pando', 'provincia' => 'Nicolás Suárez', 'ubicacion_gps' => '-11.0333,-68.7333'],
            ['nombre' => 'El Alto', 'provincia' => 'Municipio', 'ubicacion_gps' => '-16.5047,-68.1632'],
            ['nombre' => 'Quillacollo', 'provincia' => 'Cercado', 'ubicacion_gps' => '-17.4000,-66.2833'],
            ['nombre' => 'Sacaba', 'provincia' => 'Cercado', 'ubicacion_gps' => '-17.4042,-66.0408'],
            ['nombre' => 'Montero', 'provincia' => 'Obispo Santistevan', 'ubicacion_gps' => '-17.3333,-63.2500'],
            ['nombre' => 'Warnes', 'provincia' => 'Ichilo', 'ubicacion_gps' => '-17.5167,-63.1667'],
            ['nombre' => 'Villa Tunari', 'provincia' => 'Chapare', 'ubicacion_gps' => '-16.9667,-65.4167'],
        ]);

        DB::table('adoptantes')->insert([
            ['id_usuario' => 2, 'nombre_completo' => 'Juan Pérez Mamani', 'telefono' => '70123456', 'direccion' => 'Av. Arce 1234, La Paz', 'documento_identidad' => '1234567LP', 'fecha_nacimiento' => '1990-05-15', 'ocupacion' => 'Ingeniero', 'experiencia_con_animales' => true, 'descripcion_vivienda' => 'Casa con patio', 'otros_animales' => '1 perro', 'tiempo_en_casa' => '8 horas', 'referencia_personal' => 'Carlos Fernández'],
            ['id_usuario' => 3, 'nombre_completo' => 'María Gómez Quispe', 'telefono' => '68754321', 'direccion' => 'Calle Jordán 456, Santa Cruz', 'documento_identidad' => '7654321SC', 'fecha_nacimiento' => '1988-07-22', 'ocupacion' => 'Médico', 'experiencia_con_animales' => false, 'descripcion_vivienda' => 'Departamento', 'otros_animales' => 'Ninguno', 'tiempo_en_casa' => '6 horas', 'referencia_personal' => 'Ana Rodríguez'],
            ['id_usuario' => 4, 'nombre_completo' => 'Carlos López Fernández', 'telefono' => '71234567', 'direccion' => 'Av. Heroínas 789, Cochabamba', 'documento_identidad' => '9876543CB', 'fecha_nacimiento' => '1992-11-30', 'ocupacion' => 'Abogado', 'experiencia_con_animales' => true, 'descripcion_vivienda' => 'Casa pequeña', 'otros_animales' => '1 gato', 'tiempo_en_casa' => '5 horas', 'referencia_personal' => 'Laura Méndez'],
            ['id_usuario' => 5, 'nombre_completo' => 'Ana Martínez Vargas', 'telefono' => '69987654', 'direccion' => 'Calle Sucre 321, Oruro', 'documento_identidad' => '5432167OR', 'fecha_nacimiento' => '1985-09-18', 'ocupacion' => 'Profesora', 'experiencia_con_animales' => true, 'descripcion_vivienda' => 'Casa con jardín', 'otros_animales' => '2 perros', 'tiempo_en_casa' => '7 horas', 'referencia_personal' => 'Pedro Sánchez'],
            ['id_usuario' => 6, 'nombre_completo' => 'Luis Torres Rojas', 'telefono' => '72456789', 'direccion' => 'Av. Potosí 654, Potosí', 'documento_identidad' => '3216547PT', 'fecha_nacimiento' => '1995-02-10', 'ocupacion' => 'Estudiante', 'experiencia_con_animales' => false, 'descripcion_vivienda' => 'Departamento pequeño', 'otros_animales' => 'Ninguno', 'tiempo_en_casa' => '4 horas', 'referencia_personal' => 'Sofía Castro'],
        ]);

        DB::table('razas')->insert([
            ['especie' => 'Perro', 'nombre_raza' => 'Criollo boliviano'],
            ['especie' => 'Perro', 'nombre_raza' => 'Pastor Alemán'],
            ['especie' => 'Gato', 'nombre_raza' => 'Criollo'],
            ['especie' => 'Gato', 'nombre_raza' => 'Siamés'],
            ['especie' => 'Perro', 'nombre_raza' => 'Labrador Retriever'],
            ['especie' => 'Perro', 'nombre_raza' => 'Bulldog Francés'],
            ['especie' => 'Perro', 'nombre_raza' => 'Chihuahua'],
            ['especie' => 'Perro', 'nombre_raza' => 'Poodle'],
            ['especie' => 'Perro', 'nombre_raza' => 'Beagle'],
            ['especie' => 'Perro', 'nombre_raza' => 'Boxer'],
            ['especie' => 'Gato', 'nombre_raza' => 'Persa'],
            ['especie' => 'Gato', 'nombre_raza' => 'Bengalí'],
            ['especie' => 'Gato', 'nombre_raza' => 'Maine Coon'],
            ['especie' => 'Gato', 'nombre_raza' => 'Azul Ruso'],
            ['especie' => 'Gato', 'nombre_raza' => 'Esfinge'],
        ]);

        DB::table('animales')->insert([
            ['nombre' => 'Canela', 'especie' => 'Perro', 'id_raza' => 1, 'edad_anios' => 2, 'sexo' => 'Hembra', 'tamanio' => 'Mediano', 'descripcion' => 'Perro mestizo muy cariñoso', 'fecha_ingreso' => '2023-09-10', 'estado_salud' => 'Saludable', 'esterilizado' => true, 'vacunado' => true, 'estado' => 'Disponible', 'historia' => 'Rescatada de la calle en El Alto'],
            ['nombre' => 'Toby', 'especie' => 'Perro', 'id_raza' => 5, 'edad_anios' => 3, 'sexo' => 'Macho', 'tamanio' => 'Grande', 'descripcion' => 'Labrador juguetón', 'fecha_ingreso' => '2023-08-15', 'estado_salud' => 'Saludable', 'esterilizado' => true, 'vacunado' => true, 'estado' => 'En adopción', 'historia' => 'Dueño anterior se mudó al exterior'],
            ['nombre' => 'Michi', 'especie' => 'Gato', 'id_raza' => 3, 'edad_anios' => 1, 'sexo' => 'Macho', 'tamanio' => 'Pequeño', 'descripcion' => 'Gato tímido pero cariñoso', 'fecha_ingreso' => '2023-10-05', 'estado_salud' => 'Buena', 'esterilizado' => false, 'vacunado' => true, 'estado' => 'Disponible', 'historia' => 'Encontrado en parque'],
            ['nombre' => 'Luna', 'especie' => 'Gato', 'id_raza' => 4, 'edad_anios' => 2, 'sexo' => 'Hembra', 'tamanio' => 'Mediano', 'descripcion' => 'Gata vocal y activa', 'fecha_ingreso' => '2023-07-20', 'estado_salud' => 'Excelente', 'esterilizado' => true, 'vacunado' => true, 'estado' => 'Reservado', 'historia' => 'Abandonada en clínica veterinaria'],
            ['nombre' => 'Rex', 'especie' => 'Perro', 'id_raza' => 2, 'edad_anios' => 4, 'sexo' => 'Macho', 'tamanio' => 'Grande', 'descripcion' => 'Perro guardián bien entrenado', 'fecha_ingreso' => '2023-06-01', 'estado_salud' => 'Saludable', 'esterilizado' => true, 'vacunado' => true, 'estado' => 'Disponible', 'historia' => 'Donado por familia militar'],
            ['nombre' => 'Bobby', 'especie' => 'Perro', 'id_raza' => 6, 'edad_anios' => 2, 'sexo' => 'Macho', 'tamanio' => 'Pequeño', 'descripcion' => 'Bulldog francés juguetón', 'fecha_ingreso' => '2023-05-12', 'estado_salud' => 'Buena', 'esterilizado' => true, 'vacunado' => true, 'estado' => 'Adoptado', 'historia' => 'Rescatado de criadero ilegal'],
            ['nombre' => 'Pepita', 'especie' => 'Gato', 'id_raza' => 11, 'edad_anios' => 3, 'sexo' => 'Hembra', 'tamanio' => 'Mediano', 'descripcion' => 'Gata persa tranquila', 'fecha_ingreso' => '2023-04-18', 'estado_salud' => 'Excelente', 'esterilizado' => true, 'vacunado' => true, 'estado' => 'Disponible', 'historia' => 'Dueña falleció'],
            ['nombre' => 'Rocky', 'especie' => 'Perro', 'id_raza' => 7, 'edad_anios' => 1, 'sexo' => 'Macho', 'tamanio' => 'Pequeño', 'descripcion' => 'Chihuahua valiente', 'fecha_ingreso' => '2023-03-22', 'estado_salud' => 'Saludable', 'esterilizado' => false, 'vacunado' => true, 'estado' => 'Disponible', 'historia' => 'Encontrado en mercado'],
            ['nombre' => 'Nala', 'especie' => 'Gato', 'id_raza' => 12, 'edad_anios' => 2, 'sexo' => 'Hembra', 'tamanio' => 'Mediano', 'descripcion' => 'Gata bengalí activa', 'fecha_ingreso' => '2023-02-15', 'estado_salud' => 'Buena', 'esterilizado' => true, 'vacunado' => true, 'estado' => 'En adopción', 'historia' => 'Donada por familia'],
            ['nombre' => 'Thor', 'especie' => 'Perro', 'id_raza' => 9, 'edad_anios' => 5, 'sexo' => 'Macho', 'tamanio' => 'Mediano', 'descripcion' => 'Beagle olfateador', 'fecha_ingreso' => '2023-01-10', 'estado_salud' => 'Regular', 'esterilizado' => true, 'vacunado' => true, 'estado' => 'Disponible', 'historia' => 'Rescatado de abandono'],
            ['nombre' => 'Mimi', 'especie' => 'Gato', 'id_raza' => 13, 'edad_anios' => 4, 'sexo' => 'Hembra', 'tamanio' => 'Grande', 'descripcion' => 'Maine Coon majestuoso', 'fecha_ingreso' => '2022-12-05', 'estado_salud' => 'Excelente', 'esterilizado' => true, 'vacunado' => true, 'estado' => 'Disponible', 'historia' => 'Encontrado en parque'],
            ['nombre' => 'Max', 'especie' => 'Perro', 'id_raza' => 8, 'edad_anios' => 2, 'sexo' => 'Macho', 'tamanio' => 'Mediano', 'descripcion' => 'Poodle inteligente', 'fecha_ingreso' => '2022-11-20', 'estado_salud' => 'Saludable', 'esterilizado' => true, 'vacunado' => true, 'estado' => 'Adoptado', 'historia' => 'Entrenado como perro de terapia'],
            ['nombre' => 'Cleo', 'especie' => 'Gato', 'id_raza' => 15, 'edad_anios' => 1, 'sexo' => 'Hembra', 'tamanio' => 'Mediano', 'descripcion' => 'Gata esfinge cariñosa', 'fecha_ingreso' => '2022-10-15', 'estado_salud' => 'Buena', 'esterilizado' => false, 'vacunado' => true, 'estado' => 'Disponible', 'historia' => 'Necesita cuidados especiales'],
            ['nombre' => 'Zeus', 'especie' => 'Perro', 'id_raza' => 10, 'edad_anios' => 3, 'sexo' => 'Macho', 'tamanio' => 'Grande', 'descripcion' => 'Boxer energético', 'fecha_ingreso' => '2022-09-01', 'estado_salud' => 'Saludable', 'esterilizado' => true, 'vacunado' => true, 'estado' => 'Disponible', 'historia' => 'Entrenado para agility'],
            ['nombre' => 'Lucky', 'especie' => 'Perro', 'id_raza' => 1, 'edad_anios' => 7, 'sexo' => 'Macho', 'tamanio' => 'Mediano', 'descripcion' => 'Perro criollo anciano', 'fecha_ingreso' => '2022-08-15', 'estado_salud' => 'Regular', 'esterilizado' => true, 'vacunado' => true, 'estado' => 'Disponible', 'historia' => 'Buscando hogar para sus últimos años'],
        ]);

        DB::table('fotos_animales')->insert([
            ['id_animal' => 1, 'url_foto' => 'https://www.excelsior.com.mx/media/inside-the-note/pictures/2023/08/17/perro_criollo_1.jpg', 'descripcion' => 'Canela en el jardín'],
            ['id_animal' => 1, 'url_foto' => 'https://th.bing.com/th/id/OIP.mt3N3Q2K0Xj30EorMS80oQHaE8?cb=iwp2&rs=1&pid=ImgDetMain', 'descripcion' => 'Canela jugando'],
            ['id_animal' => 2, 'url_foto' => 'https://th.bing.com/th/id/OIP.GuVDlpZLRGL88uKgHqJPLAHaE8?cb=iwp2&rs=1&pid=ImgDetMain', 'descripcion' => 'Toby con pelota'],
            ['id_animal' => 3, 'url_foto' => 'https://th.bing.com/th/id/OIP.4Indvh3wGUCskoJf2GPZWwHaEs?cb=iwp2&rs=1&pid=ImgDetMain', 'descripcion' => 'Michi durmiendo'],
            ['id_animal' => 4, 'url_foto' => 'https://th.bing.com/th/id/R.6b2026c15d2cc7b6c6453118b8758eb8?rik=p5hZWemaKDXfVg&riu=http%3a%2f%2fwww.razasdeperros.com%2fwp-content%2fuploads%2f2013%2f10%2fDepositphotos_8405161_m.jpg&ehk=076xT4EInAZGdk61vPke7foOGNpYlmbQT2JXi%2fSiMIw%3d&risl=&pid=ImgRaw&r=0', 'descripcion' => 'Luna en el árbol'],
            ['id_animal' => 5, 'url_foto' => 'https://th.bing.com/th/id/OIP.5aWV0cwbE9qiUQVRRU-qMwHaE8?cb=iwp2&rs=1&pid=ImgDetMain', 'descripcion' => 'Rex entrenando'],
            ['id_animal' => 6, 'url_foto' => 'https://th.bing.com/th/id/OIP.OuT64BMb_72PBbDLQEvKQQHaE8?cb=iwp2&rs=1&pid=ImgDetMain', 'descripcion' => 'Bobby sonriendo'],
            ['id_animal' => 7, 'url_foto' => 'https://cdn.britannica.com/39/233239-050-50C0C3C5/standard-poodle-dog.jpg', 'descripcion' => 'Pepita en cojín'],
            ['id_animal' => 8, 'url_foto' => 'https://cdn.britannica.com/80/29280-050-A3A13277/Beagles-pets.jpg', 'descripcion' => 'Rocky en brazos'],
            ['id_animal' => 9, 'url_foto' => 'https://cdn.britannica.com/46/233846-050-8D30A43B/Boxer-dog.jpg', 'descripcion' => 'Nala explorando'],
            ['id_animal' => 10, 'url_foto' => 'https://static.zoomalia.com/blogz/3223/tout-savoir-sur-le-persan.jpeg', 'descripcion' => 'Thor olfateando'],
            ['id_animal' => 11, 'url_foto' => 'https://th.bing.com/th/id/R.12c531aa915f00a5c8ad600c4719cf1a?rik=1Jaz1AZWVPj3XA&pid=ImgRaw&r=0', 'descripcion' => 'Mimi majestuosa'],
            ['id_animal' => 12, 'url_foto' => 'https://th.bing.com/th/id/OIP.9AZcAWfMAdID94FLYBZRjgHaFj?cb=iwp2&rs=1&pid=ImgDetMain', 'descripcion' => 'Max en terapia'],
            ['id_animal' => 13, 'url_foto' => 'https://faunalogia.com/wp-content/uploads/gato-azul-ruso-1536x1023.jpg', 'descripcion' => 'Cleo con suéter'],
            ['id_animal' => 14, 'url_foto' => 'https://th.bing.com/th/id/OIP.gkkacIUL3UOSjOBiKVIgkQHaFA?cb=iwp2&rs=1&pid=ImgDetMain', 'descripcion' => 'Zeus corriendo'],
        ]);

        DB::table('animal_departamento')->insert([
            ['id_animal' => 1, 'id_departamento' => 1],
            ['id_animal' => 2, 'id_departamento' => 2],
            ['id_animal' => 3, 'id_departamento' => 3],
            ['id_animal' => 4, 'id_departamento' => 4],
            ['id_animal' => 5, 'id_departamento' => 5],
            ['id_animal' => 6, 'id_departamento' => 6],
            ['id_animal' => 7, 'id_departamento' => 7],
            ['id_animal' => 8, 'id_departamento' => 8],
            ['id_animal' => 9, 'id_departamento' => 9],
            ['id_animal' => 10, 'id_departamento' => 10],
            ['id_animal' => 11, 'id_departamento' => 11],
            ['id_animal' => 12, 'id_departamento' => 12],
            ['id_animal' => 13, 'id_departamento' => 13],
            ['id_animal' => 14, 'id_departamento' => 14],
            ['id_animal' => 15, 'id_departamento' => 15],
        ]);

        DB::table('solicitudes_adopcion')->insert([
            'id_adoptante' => 1,
            'id_animal' => 1,
            'motivo_adopcion' => 'Quiero darle un hogar amoroso',
            'experiencia_mascotas' => 'He tenido perros antes',
            'tipo_vivienda' => 'Casa',
            'tiene_otros_animales' => true,
            'tiempo_solo_horas_por_dia' => 4,
        ]);

        DB::table('seguimientos')->insert([
            'id_solicitud' => 1,
            'fecha_seguimiento' => '2024-01-20',
            'notas' => 'El perro se adapta bien al hogar.',
            'estado_animal' => 'Activo y saludable',
            'fotos_actuales' => 'https://ejemplo.com/foto_actual_firulais.jpg',
            'satisfaccion' => 'Excelente',
        ]);
    }

    public function down(): void
    {
        DB::table('seguimientos')->delete();
        DB::table('solicitudes_adopcion')->delete();
        DB::table('animal_departamento')->delete();
        DB::table('fotos_animales')->delete();
        DB::table('animales')->delete();
        DB::table('razas')->delete();
        DB::table('adoptantes')->delete();
        DB::table('departamentos')->delete();
        DB::table('usuarios')->delete();
    }
};
