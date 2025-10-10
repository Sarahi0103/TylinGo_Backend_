<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Personaje;
use App\Models\Moneda;
use App\Models\Skin;
use App\Models\Avatar;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuario administrador
        Usuario::create([
            'name' => 'Admin',
            'email' => 'admin@tylingoshop.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Crear usuario regular
        Usuario::create([
            'name' => 'Usuario Demo',
            'email' => 'user@tylingoshop.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        // Personajes
        Personaje::create([
            'nombre' => 'Gerrero Mandaloriano',
            'descripcion' => 'Edición especial Star Wars. Personaje legendario con armadura completa.',
            'rareza' => 'legendario',
            'etiqueta' => 'star-wars',
            'precio' => 1355.00,
            'precio_oferta' => 1200.00,
            'es_oferta' => true,
            'categoria' => 'Star Wars',
            'videojuego' => 'Fortnite',
        ]);

        Personaje::create([
            'nombre' => 'Shadow Assassin',
            'descripcion' => 'Personaje sigiloso con habilidades ninja.',
            'rareza' => 'epico',
            'etiqueta' => 'accion',
            'precio' => 950.00,
            'categoria' => 'Assassin',
            'videojuego' => 'Fortnite',
        ]);

        Personaje::create([
            'nombre' => 'Cosmic Knight',
            'descripcion' => 'Caballero galáctico con poderes especiales.',
            'rareza' => 'raro',
            'etiqueta' => 'espacial',
            'precio' => 650.00,
            'categoria' => 'Knights',
            'videojuego' => 'Fortnite',
        ]);

        // Monedas
        Moneda::create([
            'nombre' => 'V-Bucks 1000',
            'descripcion' => 'Moneda premium de Fortnite. Úsala para comprar pases de batalla y skins.',
            'rareza' => 'comun',
            'etiqueta' => 'moneda-virtual',
            'precio' => 100.00,
            'categoria' => 'Moneda Virtual',
            'videojuego' => 'Fortnite',
        ]);

        Moneda::create([
            'nombre' => 'V-Bucks 5000',
            'descripcion' => 'Pack grande de V-Bucks con 20% de descuento.',
            'rareza' => 'raro',
            'etiqueta' => 'moneda-virtual',
            'precio' => 450.00,
            'precio_oferta' => 400.00,
            'es_oferta' => true,
            'categoria' => 'Moneda Virtual',
            'videojuego' => 'Fortnite',
        ]);

        Moneda::create([
            'nombre' => 'COD Points 2400',
            'descripcion' => 'Moneda del juego Call of Duty. Compra pases de batalla y bundles.',
            'rareza' => 'comun',
            'etiqueta' => 'moneda-virtual',
            'precio' => 200.00,
            'categoria' => 'Moneda Virtual',
            'videojuego' => 'Call of Duty',
        ]);

        // Skins
        Skin::create([
            'nombre' => 'Dragón de Hielo',
            'descripcion' => 'Skin épico de arma con efectos de congelamiento.',
            'rareza' => 'epico',
            'etiqueta' => 'armas',
            'precio' => 750.00,
            'categoria' => 'Armas',
            'videojuego' => 'CS:GO',
        ]);

        Skin::create([
            'nombre' => 'Flamingo Rosa',
            'descripcion' => 'Skin divertido y colorido para tu pico.',
            'rareza' => 'raro',
            'etiqueta' => 'festival',
            'precio' => 500.00,
            'categoria' => 'Herramientas',
            'videojuego' => 'Fortnite',
        ]);

        Skin::create([
            'nombre' => 'Nebula Galaxy',
            'descripcion' => 'Skin con efectos de galaxia para tu vehículo.',
            'rareza' => 'legendario',
            'etiqueta' => 'espacial',
            'precio' => 1100.00,
            'precio_oferta' => 950.00,
            'es_oferta' => true,
            'categoria' => 'Vehículos',
            'videojuego' => 'Rocket League',
        ]);

        // Avatares
        Avatar::create([
            'nombre' => 'Gato Espacial',
            'descripcion' => 'Avatar animado de un gato en traje de astronauta.',
            'rareza' => 'raro',
            'etiqueta' => 'anime',
            'precio' => 150.00,
            'categoria' => 'Animado',
            'videojuego' => 'Discord',
        ]);

        Avatar::create([
            'nombre' => 'Samurai Legendario',
            'descripcion' => 'Avatar épico de samurai con animación.',
            'rareza' => 'epico',
            'etiqueta' => 'gaming',
            'precio' => 300.00,
            'categoria' => 'Gaming',
            'videojuego' => 'Steam',
        ]);

        Avatar::create([
            'nombre' => 'Pixel Hero',
            'descripcion' => 'Avatar retro en estilo pixel art.',
            'rareza' => 'comun',
            'etiqueta' => 'retro',
            'precio' => 80.00,
            'categoria' => 'Retro',
            'videojuego' => 'Discord',
        ]);
    }
}

