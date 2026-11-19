<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Comprobante de Pago') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8 border border-gray-200">
                
                <div class="text-center border-b pb-4 mb-6">
                    <h1 class="text-3xl font-bold text-indigo-600">GymPro</h1>
                    <p class="text-gray-500">Comprobante de Pago #{{ str_pad($pago->id, 6, '0', STR_PAD_LEFT) }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                    <div>
                        <p class="text-gray-500 font-semibold">Cliente / Socio:</p>
                        <p class="text-gray-800 font-bold text-base">{{ $pago->membresia->socio->nombres }} {{ $pago->membresia->socio->apellidos }}</p>
                        <p class="text-gray-600">DNI: {{ $pago->membresia->socio->dni }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-gray-500 font-semibold">Fecha de Emisión:</p>
                        <p class="text-gray-800">{{ $pago->fecha_pago }}</p>
                        <p class="text-gray-600">Atendido por: {{ $pago->usuario->name }}</p>
                    </div>
                </div>

                <table class="w-full mb-6 border-collapse border border-gray-200 text-sm">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-gray-200 p-2 text-left">Concepto / Plan</th>
                            <th class="border border-gray-200 p-2 text-center">Duración</th>
                            <th class="border border-gray-200 p-2 text-right">Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border border-gray-200 p-2">{{ $pago->membresia->plan->nombre }}</td>
                            <td class="border border-gray-200 p-2 text-center">{{ $pago->membresia->plan->duracion_dias }} días</td>
                            <td class="border border-gray-200 p-2 text-right">S/ {{ number_format($pago->monto, 2) }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="flex justify-between items-center border-t pt-4">
                    <p class="text-sm text-gray-600">Medio de pago: <span class="font-semibold uppercase">{{ $pago->medio_pago }}</span></p>
                    <p class="text-xl font-bold text-gray-800">Total: S/ {{ number_format($pago->monto, 2) }}</p>
                </div>

                <div class="mt-8 text-center">
                    <button onclick="window.print()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded">
                        Imprimir Comprobante
                    </button>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>