<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    use WithoutModelEvents;

    private array $palette = [
        '#343a40', '#6f42c1', '#d63384', '#198754', '#0d6efd', '#fd7e14', '#dc3545', '#20c997', '#6610f2', '#e83e8c',
    ];

    public function run(): void
    {
        $categories = [
            ['name' => 'Ropa Mujer', 'slug' => 'ropa-mujer', 'description' => 'Vestidos, blusas, faldas y conjuntos para mujer.'],
            ['name' => 'Ropa Hombre', 'slug' => 'ropa-hombre', 'description' => 'Camisas, pantalones, chaquetas y más para hombre.'],
            ['name' => 'Niños', 'slug' => 'ninos', 'description' => 'Moda infantil cómoda y duradera.'],
            ['name' => 'Calzado', 'slug' => 'calzado', 'description' => 'Zapatos, tenis y sandalias para toda la familia.'],
            ['name' => 'Accesorios', 'slug' => 'accesorios', 'description' => 'Bolsos, cinturones, gorras y complementos.'],
        ];

        $productsByCategory = [
            'ropa-mujer' => [
                'Vestido floral midi' => 45.99,
                'Blusa de seda' => 29.90,
                'Falda plisada' => 34.50,
                'Conjunto deportivo mujer' => 52.00,
                'Chaqueta de mezclilla' => 64.00,
            ],
            'ropa-hombre' => [
                'Camisa de lino' => 32.50,
                'Pantalón chino slim' => 39.90,
                'Chaqueta bomber' => 58.00,
                'Polo básico algodón' => 24.99,
                'Jeans straight' => 47.00,
            ],
            'ninos' => [
                'Conjunto de niño 2 piezas' => 22.90,
                'Vestido infantil princesa' => 26.50,
                'Sudadera con capucha kids' => 28.00,
                'Pijama de algodón niños' => 19.90,
            ],
            'calzado' => [
                'Tenis urbanos blancos' => 55.00,
                'Zapatos casuales cuero' => 72.00,
                'Sandalias de verano' => 29.90,
                'Botines de invierno' => 68.50,
                'Tenis deportivos running' => 49.99,
            ],
            'accesorios' => [
                'Bolso tote de lona' => 35.00,
                'Cinturón de cuero clásico' => 21.50,
                'Gorra de béisbol premium' => 17.99,
                'Reloj minimalista' => 89.00,
                'Mochila urbana' => 42.00,
            ],
        ];

        File::ensureDirectoryExists(public_path('images/products'));

        foreach ($categories as $categoryData) {
            $category = Category::create($categoryData);
            $i = 0;

            foreach ($productsByCategory[$categoryData['slug']] ?? [] as $name => $price) {
                $i++;
                $slug = Str::slug($name);
                $image = "images/products/{$slug}.svg";
                $this->generateSvg(public_path($image), $name, $this->palette[count($category->products) % count($this->palette)]);

                Product::create([
                    'category_id' => $category->id,
                    'name' => $name,
                    'slug' => $slug,
                    'description' => "{$name} de la colección {$category->name} de Vexia Deluxe. Confeccionado con materiales de alta calidad para ofrecer comodidad y estilo en cada uso.",
                    'price' => $price,
                    'stock' => rand(5, 60),
                    'image' => $image,
                    'is_active' => true,
                ]);
            }
        }
    }

    private function generateSvg(string $path, string $label, string $color): void
    {
        $safe = htmlspecialchars($label, ENT_QUOTES);
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="600" viewBox="0 0 600 600">'
            . '<rect width="600" height="600" fill="' . $color . '"/>'
            . '<circle cx="300" cy="270" r="90" fill="rgba(255,255,255,0.25)"/>'
            . '<text x="300" y="430" font-family="Segoe UI, Arial, sans-serif" font-size="34" fill="#ffffff" text-anchor="middle" font-weight="bold">'
            . $safe . '</text>'
            . '<text x="300" y="480" font-family="Segoe UI, Arial, sans-serif" font-size="22" fill="rgba(255,255,255,0.85)" text-anchor="middle">Vexia Deluxe</text>'
            . '</svg>';

        File::put($path, $svg);
    }
}
