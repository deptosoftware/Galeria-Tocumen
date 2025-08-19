from PIL import Image
import os

# Ruta base de tu galería
base_path = r"F:\inetpub\wwwroot\galeria-tocumen\public\gallery"

# Umbral mínimo en bytes (4 MB)
min_size_bytes = 4 * 1024 * 1024

# Extensiones válidas
valid_extensions = ('.jpg', '.jpeg', '.png')

# Recorre carpetas recursivamente
for root, dirs, files in os.walk(base_path):
    for file in files:
        if file.lower().endswith(valid_extensions):
            file_path = os.path.join(root, file)
            size_bytes = os.path.getsize(file_path)

            if size_bytes <= min_size_bytes:
                print(f"🔹 Omitido (<=4MB): {file_path}")
                continue

            try:
                img = Image.open(file_path)
                format = img.format

                # Optimizar imagen
                img.save(file_path, format=format, optimize=True, quality=85)

                new_size = os.path.getsize(file_path)
                print(f"✅ Optimizado: {file_path} ({round(size_bytes/1024/1024,2)}MB → {round(new_size/1024/1024,2)}MB)")
            except Exception as e:
                print(f"❌ Error al optimizar {file_path}: {e}")
