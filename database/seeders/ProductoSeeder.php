<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            [
                'nombre' => 'Concha Vainilla',
                'descripcion' => 'Clásica con costra crujiente de azúcar.',
                'precio' => 18.00,
                'imagen' => 'https://images.unsplash.com/photo-1581333100576-b73bbe79c210?q=80&w=600&auto=format&fit=crop',
                'categoria' => 'pan'
            ],
            [
                'nombre' => 'Bolillo de Piedra',
                'descripcion' => 'Artesanal horneado en piso de piedra.',
                'precio' => 4.50,
                'imagen' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=600&auto=format&fit=crop',
                'categoria' => 'pan'
            ],
            [
                'nombre' => 'Pan de Muerto',
                'descripcion' => 'Tradicional con azahar y azúcar glass.',
                'precio' => 25.00,
                'imagen' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?q=80&w=600&auto=format&fit=crop',
                'categoria' => 'pan'
            ],
            [
                'nombre' => 'Oreja Hojaldrada',
                'descripcion' => 'Hojaldre caramelizado en forma de corazón.',
                'precio' => 16.00,
                'imagen' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?q=80&w=600&auto=format&fit=crop',
                'categoria' => 'pan'
            ],
            [
                'nombre' => 'Dona de Azúcar',
                'descripcion' => 'Frita al momento con canela y azúcar.',
                'precio' => 15.00,
                'imagen' => 'https://images.unsplash.com/photo-1514517604298-cf80e0fb7f1e?q=80&w=600&auto=format&fit=crop',
                'categoria' => 'pan'
            ],

            [
                'nombre' => 'Croissant Mantequilla',
                'descripcion' => '100% mantequilla pura francesa.',
                'precio' => 35.00,
                'imagen' => 'https://images.unsplash.com/photo-1555507036-1111f588768e?q=80&w=600&auto=format&fit=crop',
                'categoria' => 'reposteria'
            ],
            [
                'nombre' => 'Pastel de Chocolate',
                'descripcion' => 'Bizcocho húmedo con ganache amargo.',
                'precio' => 65.00,
                'imagen' => 'https://images.unsplash.com/photo-1606313564583-e96a44d33446?q=80&w=600&auto=format&fit=crop',
                'categoria' => 'reposteria'
            ],
            [
                'nombre' => 'Cheesecake Fresa',
                'descripcion' => 'Crema de queso y fresas naturales.',
                'precio' => 55.00,
                'imagen' => 'https://images.unsplash.com/photo-1524351199679-46cddf530c04?q=80&w=600&auto=format&fit=crop',
                'categoria' => 'reposteria'
            ],
            [
                'nombre' => 'Tartaleta Frutal',
                'descripcion' => 'Frutas frescas sobre crema pastelera.',
                'precio' => 48.00,
                'imagen' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?q=80&w=600&auto=format&fit=crop',
                'categoria' => 'reposteria'
            ],
            [
                'nombre' => 'Muffin Arándano',
                'descripcion' => 'Esponjoso con arándanos azules.',
                'precio' => 28.00,
                'imagen' => 'https://images.unsplash.com/photo-1607958996333-41aef7caefaa?q=80&w=600&auto=format&fit=crop',
                'categoria' => 'reposteria'
            ],

            [
                'nombre' => 'Café Americano',
                'descripcion' => 'Grano de altura recién molido.',
                'precio' => 32.00,
                'imagen' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?q=80&w=600&auto=format&fit=crop',
                'categoria' => 'bebidas'
            ],
            [
                'nombre' => 'Capuccino Slim',
                'descripcion' => 'Espresso con leche cremosa espumada.',
                'precio' => 45.00,
                'imagen' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?q=80&w=600&auto=format&fit=crop',
                'categoria' => 'bebidas'
            ],
            [
                'nombre' => 'Chocolate Abuelita',
                'descripcion' => 'Artesanal con un toque de canela.',
                'precio' => 48.00,
                'imagen' => 'https://images.unsplash.com/photo-1544787210-22bb840c5d6f?q=80&w=600&auto=format&fit=crop',
                'categoria' => 'bebidas'
            ],
            [
                'nombre' => 'Té Chai Latte',
                'descripcion' => 'Mezcla de especias y leche suave.',
                'precio' => 52.00,
                'imagen' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?q=80&w=600&auto=format&fit=crop',
                'categoria' => 'bebidas'
            ],
            [
                'nombre' => 'Jugo de Naranja',
                'descripcion' => 'Natural 100% recién exprimido.',
                'precio' => 38.00,
                'imagen' => 'https://images.unsplash.com/photo-1621506289937-a8e4df240d0b?q=80&w=600&auto=format&fit=crop',
                'categoria' => 'bebidas'
            ],
        ];

        foreach ($productos as $item) {
            Producto::create($item);
        }
    }
}
