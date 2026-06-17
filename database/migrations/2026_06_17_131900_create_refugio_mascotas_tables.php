<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departamentos', function (Blueprint $table) {
            $table->increments('id_departamento');
            $table->string('nombre', 50);
            $table->string('provincia', 45);
            $table->string('ubicacion_gps', 100)->nullable();
        });

        Schema::create('usuarios', function (Blueprint $table) {
            $table->increments('id_usuario');
            $table->string('correo', 150)->unique();
            $table->string('contrasena', 255);
            $table->enum('rol', ['administrador', 'adoptante']);
            $table->boolean('activo')->default(true);
            $table->timestamp('fecha_registro')->useCurrent();
        });

        Schema::create('adoptantes', function (Blueprint $table) {
            $table->increments('id_adoptante');
            $table->unsignedInteger('id_usuario');
            $table->string('nombre_completo', 150);
            $table->string('telefono', 20);
            $table->text('direccion');
            $table->string('documento_identidad', 50)->unique();
            $table->date('fecha_nacimiento');
            $table->string('ocupacion', 100)->nullable();
            $table->boolean('experiencia_con_animales')->nullable();
            $table->text('descripcion_vivienda')->nullable();
            $table->text('otros_animales')->nullable();
            $table->string('tiempo_en_casa', 100)->nullable();
            $table->string('referencia_personal', 100)->nullable();

            $table->foreign('id_usuario')
                ->references('id_usuario')
                ->on('usuarios')
                ->cascadeOnDelete();
        });

        Schema::create('razas', function (Blueprint $table) {
            $table->increments('id_raza');
            $table->enum('especie', ['Perro', 'Gato']);
            $table->string('nombre_raza', 100);
        });

        Schema::create('animales', function (Blueprint $table) {
            $table->increments('id_animal');
            $table->string('nombre', 50);
            $table->enum('especie', ['Perro', 'Gato']);
            $table->unsignedInteger('id_raza')->nullable();
            $table->integer('edad_anios')->nullable();
            $table->enum('sexo', ['Macho', 'Hembra']);
            $table->enum('tamanio', ['Pequeño', 'Mediano', 'Grande']);
            $table->text('descripcion')->nullable();
            $table->date('fecha_ingreso');
            $table->string('estado_salud', 100)->nullable();
            $table->boolean('esterilizado')->default(false);
            $table->boolean('vacunado')->default(false);
            $table->enum('estado', ['Disponible', 'En adopción', 'Adoptado', 'Reservado'])->default('Disponible');
            $table->text('historia')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();

            $table->foreign('id_raza')
                ->references('id_raza')
                ->on('razas');
        });

        Schema::create('fotos_animales', function (Blueprint $table) {
            $table->increments('id_foto');
            $table->unsignedInteger('id_animal');
            $table->text('url_foto');
            $table->text('descripcion')->nullable();

            $table->foreign('id_animal')
                ->references('id_animal')
                ->on('animales')
                ->cascadeOnDelete();
        });

        Schema::create('animal_departamento', function (Blueprint $table) {
            $table->unsignedInteger('id_animal');
            $table->unsignedInteger('id_departamento');
            $table->primary(['id_animal', 'id_departamento']);

            $table->foreign('id_animal')
                ->references('id_animal')
                ->on('animales')
                ->cascadeOnDelete();

            $table->foreign('id_departamento')
                ->references('id_departamento')
                ->on('departamentos')
                ->cascadeOnDelete();
        });

        Schema::create('solicitudes_adopcion', function (Blueprint $table) {
            $table->increments('id_solicitud');
            $table->unsignedInteger('id_adoptante');
            $table->unsignedInteger('id_animal');
            $table->timestamp('fecha_solicitud')->useCurrent();
            $table->enum('estado', ['Pendiente', 'Aprobada', 'Rechazada', 'En revisión'])->default('Pendiente');
            $table->text('motivo_adopcion');
            $table->text('experiencia_mascotas')->nullable();
            $table->enum('tipo_vivienda', ['Casa', 'Departamento', 'Otro']);
            $table->boolean('tiene_otros_animales')->nullable();
            $table->integer('tiempo_solo_horas_por_dia')->nullable();
            $table->timestamp('fecha_respuesta')->nullable();
            $table->text('notas_admin')->nullable();

            $table->foreign('id_adoptante')
                ->references('id_adoptante')
                ->on('adoptantes')
                ->cascadeOnDelete();

            $table->foreign('id_animal')
                ->references('id_animal')
                ->on('animales')
                ->cascadeOnDelete();
        });

        Schema::create('seguimientos', function (Blueprint $table) {
            $table->increments('id_seguimiento');
            $table->unsignedInteger('id_solicitud');
            $table->date('fecha_seguimiento');
            $table->text('notas')->nullable();
            $table->text('estado_animal')->nullable();
            $table->text('fotos_actuales')->nullable();
            $table->enum('satisfaccion', ['Excelente', 'Bueno', 'Regular', 'Malo'])->nullable();

            $table->foreign('id_solicitud')
                ->references('id_solicitud')
                ->on('solicitudes_adopcion')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seguimientos');
        Schema::dropIfExists('solicitudes_adopcion');
        Schema::dropIfExists('animal_departamento');
        Schema::dropIfExists('fotos_animales');
        Schema::dropIfExists('animales');
        Schema::dropIfExists('razas');
        Schema::dropIfExists('adoptantes');
        Schema::dropIfExists('usuarios');
        Schema::dropIfExists('departamentos');
    }
};
