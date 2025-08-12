<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crear Nuevo Paciente') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Agregamos un bloque para mostrar errores de validación generales --}}
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('patients.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div>
                            <x-input-label for="name" :value="__('Nombre')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
                            {{-- <x-input-error :messages="$errors->get('name')" class="mt-2" /> --}}
                        </div>

                        <div class="mt-4">
                            <x-input-label for="birth_date" :value="__('Fecha de Nacimiento')" />
                            <x-text-input id="birth_date" class="block mt-1 w-full" type="date" name="birth_date" :value="old('birth_date')" />
                            {{-- <x-input-error :messages="$errors->get('birth_date')" class="mt-2" /> --}}
                        </div>

                        <div class="mt-4">
                            <x-input-label for="contact_info" :value="__('Información de Contacto')" />
                            <x-text-input id="contact_info" class="block mt-1 w-full" type="text" name="contact_info" :value="old('contact_info')" />
                            {{-- <x-input-error :messages="$errors->get('contact_info')" class="mt-2" /> --}}
                        </div>

                        {{-- Campo para cargar un solo archivo --}}
                        <div class="mt-4">
                            <x-input-label for="file" :value="__('Cargar Archivo (PDF, JPG, PNG)')" />
                            <x-text-input id="file" class="block mt-1 w-full" type="file" name="file" />
                            {{-- <x-input-error :messages="$errors->get('file')" class="mt-2" /> --}}
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ms-4">
                                {{ __('Guardar Paciente') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
