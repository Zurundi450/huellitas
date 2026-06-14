<?php
session_start();
if(!isset($_SESSION['usuario'])) {
    header("location: index.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Mascota - Huellitas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="max-w-2xl mx-auto p-6">
        <a href="pets.php" class="text-blue-600 mb-4 inline-block">← Volver a mis mascotas</a>
        
        <div class="bg-white rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold mb-6">Agregar Nueva Mascota</h1>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    Mascota agregada exitosamente!
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    Error al agregar la mascota. Intenta nuevamente.
                </div>
            <?php endif; ?>
            
            <form action="procesar_mascota.php" method="POST" enctype="multipart/form-data">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Columna 1 -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 mb-2">Foto de la mascota</label>
                            <input type="file" name="foto" accept="image/*" class="w-full p-2 border rounded">
                            <p class="text-xs text-gray-500 mt-1">Formatos: JPG, PNG, GIF (Máx. 2MB)</p>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Nombre *</label>
                            <input type="text" name="nombre" required class="w-full p-2 border rounded">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Edad (años)</label>
                            <input type="number" name="edad" min="0" max="30" class="w-full p-2 border rounded">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Especie *</label>
                            <select name="especie" required class="w-full p-2 border rounded">
                                <option value="">Seleccionar especie</option>
                                <option value="Perro">Perro</option>
                                <option value="Gato">Gato</option>
                                <option value="Conejo">Conejo</option>
                                <option value="Ave">Ave</option>
                                <option value="Roedor">Roedor</option>
                                <option value="Reptil">Reptil</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Columna 2 -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-gray-700 mb-2">Raza</label>
                            <input type="text" name="raza" class="w-full p-2 border rounded" placeholder="Ej: Labrador, Siames, etc.">
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 mb-2">Color</label>
                            <input type="text" name="color" class="w-full p-2 border rounded" placeholder="Ej: Negro, Blanco, Marrón, etc.">
                        </div>
                        
                        <div class="bg-yellow-50 p-4 rounded border border-yellow-200">
                            <label class="flex items-center mb-2">
                                <input type="checkbox" name="enfermedad" id="enfermedad" class="mr-2">
                                <span class="text-gray-700 font-medium">¿Tiene alguna condición de salud?</span>
                            </label>
                            <textarea name="enfermedad_especificar" id="enfermedad_especificar" 
                                      placeholder="Describe la condición de salud..." 
                                      class="w-full p-2 border rounded hidden" 
                                      rows="3"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6 flex gap-4">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded font-medium">
                        Agregar Mascota
                    </button>
                    <a href="pets.php" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded font-medium">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Mostrar/ocultar campo de enfermedad
        document.getElementById('enfermedad').addEventListener('change', function() {
            const textarea = document.getElementById('enfermedad_especificar');
            if (this.checked) {
                textarea.classList.remove('hidden');
                textarea.required = true;
            } else {
                textarea.classList.add('hidden');
                textarea.required = false;
                textarea.value = '';
            }
        });
    </script>
</body>
</html>