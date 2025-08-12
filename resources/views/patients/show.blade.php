<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalles del Paciente') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-xl font-semibold mb-4">{{ $patient->name }}</h3>



                    <div class="mb-4">
                        <p class="text-gray-600"><strong>Fecha de Nacimiento:</strong>
                            {{ $patient->birth_date ? \Carbon\Carbon::parse($patient->birth_date)->format('d/m/Y') : 'N/A' }}
                        </p>
                        <p class="text-gray-600"><strong>Contacto:</strong> {{ $patient->contact_info ?? 'N/A' }}</p>
                    </div>

                    <hr class="my-6">

                    <h4 class="text-lg font-semibold mb-3">Archivos Subidos</h4>

                    @if ($patient->files->isEmpty())
                        <p class="text-gray-600">No hay archivos para este paciente.</p>
                    @else
                        <ul class="list-disc list-inside">
                            @foreach ($patient->files as $file)
                                <li>
                                    <a href="{{ route('files.show', $file) }}"
                                        class="text-indigo-600 hover:text-indigo-900"
                                        target="_blank">{{ $file->file_name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
