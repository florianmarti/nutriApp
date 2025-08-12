<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Support\Facades\Storage; // Importa la fachada de Storage
use Illuminate\Support\Facades\Auth;    // Importa la fachada de Auth

class FileController extends Controller
{
    /**
     * Display the specified resource (download file).
     */
    public function show(File $file)
    {
        // 1. Verificar que el médico autenticado es dueño del paciente al que pertenece el archivo.
        // Esto es crucial para la seguridad, asegurando que un médico solo acceda a los archivos de SUS pacientes.
        if (Auth::id() !== $file->patient->user_id) {
            // Si el médico no es el dueño, se aborta la solicitud con un error 403 (Acceso Prohibido).
            abort(403, 'Acceso no autorizado al archivo.');
        }

        // 2. Verificar que el archivo realmente existe en el disco de almacenamiento 'public'.
        // Es una buena práctica para evitar errores si el registro en DB no corresponde a un archivo físico.
        if (Storage::disk('public')->exists($file->file_path)) {

            // 3. Devolver el archivo para su descarga forzada.
            // Laravel generará una respuesta HTTP que fuerza al navegador a descargar el archivo.
            return response()->download(Storage::disk('public')->path($file->file_path), $file->file_name);
        }

        // Si el archivo no se encuentra físicamente en la ruta especificada, lanzar un error 404.
        abort(404, 'Archivo no encontrado en el servidor.');
    }
}
