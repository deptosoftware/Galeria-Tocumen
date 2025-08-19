<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;


class GenerarThumbnails extends Command
{
    protected $signature = 'galeria:miniaturas';
    protected $description = 'Genera miniaturas para todas las imágenes en public/gallery y subcarpetas';

    public function handle()
    {
        $manager = new ImageManager(new GdDriver());
        $basePath = public_path('gallery');
        $extensiones = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!File::exists($basePath)) {
            $this->error("No se encontró la carpeta: $basePath");
            return 1;
        }

        $carpetas = collect(File::allFiles($basePath))
            ->map(fn($file) => $file->getPath())
            ->unique()
            ->prepend($basePath)
            ->values();

        foreach ($carpetas as $carpeta) {
            $thumbs = $carpeta . '/thumbnails';
            if (!File::exists($thumbs)) {
                File::makeDirectory($thumbs, 0755, true);
            }

            $imagenes = File::files($carpeta);
            foreach ($imagenes as $img) {
                if (!in_array(strtolower($img->getExtension()), $extensiones)) continue;

                $nombre = pathinfo($img->getFilename(), PATHINFO_FILENAME);
                $rutaMiniatura = $thumbs . '/' . $nombre . '.webp';

                if (!File::exists($rutaMiniatura)) {
                    try {
                        $image = $manager->read($img->getPathname())
                            ->scale(width: 300)
                            ->toWebp(75);

                        $image->save($rutaMiniatura);
                        $this->info("Miniatura creada: $rutaMiniatura");
                    } catch (\Exception $e) {
                        $this->error("Error procesando {$img->getFilename()}: " . $e->getMessage());
                    }
                }
            }
        }

        $this->info("✔ Miniaturas generadas correctamente.");
        return 0;
    }
}
