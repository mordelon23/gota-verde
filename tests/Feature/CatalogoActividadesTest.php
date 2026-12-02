<?php

use App\Models\Actividad;
use App\Models\User;
use App\Services\EstimadorConsumo;
use Database\Seeders\ActividadInicialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('amplía el catálogo sin sobrescribir ni reactivar actividades existentes', function (): void {
    $ducha = Actividad::create([
        'clave' => 'ducha', 'nombre' => 'Ducha personalizada', 'unidad' => 'minuto',
        'litros_por_unidad' => 7, 'referencia_eficiente' => 4, 'activa' => false,
    ]);
    $this->seed(ActividadInicialSeeder::class);
    $this->assertDatabaseCount('actividades', 41);
    $this->assertDatabaseHas('actividades', [
        'id' => $ducha->id, 'clave' => 'ducha', 'nombre' => 'Ducha personalizada',
        'litros_por_unidad' => 7, 'referencia_eficiente' => 4, 'activa' => false,
    ]);
    $this->seed(ActividadInicialSeeder::class);
    $this->assertDatabaseCount('actividades', 41);
    $this->assertDatabaseHas('actividades', ['id' => $ducha->id, 'activa' => false]);
});

it('mantiene el cálculo original de ducha e incorpora las distintas capacidades de lavadora', function (): void {
    $this->seed(ActividadInicialSeeder::class);
    $estimador = app(EstimadorConsumo::class);
    $ducha = Actividad::where('clave', 'ducha')->sole();
    expect($estimador->estimar($ducha, 3))->toBe(['litros_consumidos' => 30.0, 'litros_ahorrados' => 20.0]);
    $frontal = Actividad::where('clave', 'lavadora_frontal_10_14')->sole();
    $superior = Actividad::where('clave', 'lavadora_superior_20_mas')->sole();
    expect($estimador->estimar($frontal, 2))->toBe(['litros_consumidos' => 100.0, 'litros_ahorrados' => 0.0]);
    expect($estimador->estimar($superior, 1))->toBe(['litros_consumidos' => 150.0, 'litros_ahorrados' => 0.0]);
    expect(Actividad::where('clave', 'like', 'lavadora_frontal_%')->count())->toBe(4);
    expect(Actividad::where('clave', 'like', 'lavadora_superior_%')->count())->toBe(4);
});

it('permite registrar una nueva actividad mediante el flujo de hábitos existente', function (): void {
    $this->seed(ActividadInicialSeeder::class);
    $usuario = User::factory()->create();
    $vivienda = viviendaDe($usuario);
    $actividad = Actividad::where('clave', 'lavadora_frontal_10_14')->sole();
    $this->actingAs($usuario)->get(route('habitos.create'))->assertOk()->assertSee('Lavar ropa')->assertSee($actividad->nombre);
    $this->post(route('habitos.store'), [
        'actividad_id' => $actividad->id,
        'cantidad' => 2,
        'fecha' => now()->toDateString(),
    ])->assertRedirect(route('dashboard'));
    $this->assertDatabaseHas('registros_habito', [
        'user_id' => $usuario->id, 'vivienda_id' => $vivienda->id,
        'actividad_id' => $actividad->id, 'cantidad' => 2,
        'litros_consumidos' => 100, 'litros_ahorrados' => 0,
    ]);
});

it('retira las cuatro actividades solicitadas sin eliminar sus registros ni sus IDs', function (): void {
    $usuario = User::factory()->create();
    $vivienda = viviendaDe($usuario);
    $anterior = Actividad::create([
        'clave' => 'agua_beber', 'nombre' => 'Agua para beber', 'unidad' => 'litro',
        'litros_por_unidad' => 1, 'referencia_eficiente' => 0, 'activa' => true,
    ]);
    $registro = \App\Models\RegistroHabito::create([
        'user_id' => $usuario->id, 'vivienda_id' => $vivienda->id,
        'actividad_id' => $anterior->id, 'fecha' => now()->toDateString(),
        'cantidad' => 2, 'litros_consumidos' => 2, 'litros_ahorrados' => 0,
    ]);
    $this->seed(ActividadInicialSeeder::class);
    $this->assertDatabaseHas('actividades', ['id' => $anterior->id, 'activa' => false]);
    $this->assertDatabaseHas('registros_habito', ['id' => $registro->id, 'actividad_id' => $anterior->id, 'litros_consumidos' => 2]);
    $this->actingAs($usuario)->get(route('habitos.create'))->assertOk()->assertDontSee('Agua para beber');
    $this->post(route('habitos.store'), ['actividad_id' => $anterior->id, 'cantidad' => 2, 'fecha' => now()->toDateString()])->assertSessionHasErrors('actividad_id');
});

it('registra litros conocidos sin aplicar un factor adicional ni generar ahorro', function (): void {
    $this->seed(ActividadInicialSeeder::class);
    $usuario = User::factory()->create();
    $vivienda = viviendaDe($usuario);
    $actividad = Actividad::where('clave', 'lavadora_consumo_conocido')->sole();
    $this->actingAs($usuario)->post(route('habitos.store'), [
        'actividad_id' => $actividad->id, 'cantidad' => 137.5, 'fecha' => now()->toDateString(),
    ])->assertRedirect(route('dashboard'));
    $this->assertDatabaseHas('registros_habito', [
        'vivienda_id' => $vivienda->id, 'actividad_id' => $actividad->id,
        'cantidad' => 137.5, 'litros_consumidos' => 137.5, 'litros_ahorrados' => 0,
    ]);
});

it('agrupa las 41 variantes activas en 17 actividades y conserva las personalizadas', function (): void {
    $this->seed(ActividadInicialSeeder::class);
    $grupos = collect(config('catalogo_habitos.grupos'));
    expect($grupos)->toHaveCount(17);
    $claves = $grupos->flatMap(fn ($grupo) => $grupo['claves']);
    expect($claves->unique())->toHaveCount(41);
    expect(Actividad::whereIn('clave', $claves)->where('activa', true)->count())->toBe(41);
    $usuario = User::factory()->create();
    viviendaDe($usuario);
    Actividad::create(['clave' => 'prueba_personalizada', 'nombre' => 'Actividad personalizada', 'unidad' => 'minuto', 'litros_por_unidad' => 3, 'referencia_eficiente' => 0, 'activa' => true]);
    $html = $this->actingAs($usuario)->get(route('habitos.create'))->assertOk()->assertSee('Actividad personalizada')->getContent();
    expect(substr_count($html, 'class="gv-fila-actividad"'))->toBe(18);
});
