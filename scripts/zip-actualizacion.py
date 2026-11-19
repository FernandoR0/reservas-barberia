"""Crea deploy/actualizacion.zip solo con lo que cambia al retocar el diseño:
index.php, build/, img/ y las vistas. No incluye el .env del servidor.

Uso (después de scripts/empaquetar-infinityfree.sh):  python scripts/zip-actualizacion.py
"""
import os
import zipfile

base = 'deploy/htdocs'
destino = 'deploy/actualizacion.zip'
incluir = ['index.php', 'build', 'img', 'laravel/resources/views']

n = 0
with zipfile.ZipFile(destino, 'w', zipfile.ZIP_DEFLATED, compresslevel=9) as z:
    for item in incluir:
        ruta = os.path.join(base, item)
        archivos = [ruta] if os.path.isfile(ruta) else [
            os.path.join(c, f) for c, _, fs in os.walk(ruta) for f in fs
        ]
        for a in archivos:
            if os.path.getsize(a) == 0:  # InfinityFree omite archivos vacíos
                continue
            z.write(a, os.path.relpath(a, base).replace(os.sep, '/'))
            n += 1

print(f'{destino}: {n} archivos, {os.path.getsize(destino) // 1024} KB')
