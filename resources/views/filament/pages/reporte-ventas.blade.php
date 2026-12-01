<x-filament-panels::page>

    <div class="grid grid-cols-2 gap-4 mb-6">

        <div class="bg-success-600 text-white p-6 rounded-xl">
            <h2 class="text-lg font-bold">Total de Ventas</h2>
            <p class="text-3xl font-bold">
                ${{ number_format($this->totalVentas, 2) }}
            </p>
        </div>

        <div class="bg-primary-600 text-white p-6 rounded-xl">
            <h2 class="text-lg font-bold">Cantidad de Ventas</h2>
            <p class="text-3xl font-bold">
                {{ $this->cantidadVentas }}
            </p>
        </div>

    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-100">

                <tr>
                    <th class="p-3 text-left">Escuela</th>
                    <th class="p-3 text-left">Concepto</th>
                    <th class="p-3 text-left">Total</th>
                    <th class="p-3 text-left">Fecha</th>
                </tr>

            </thead>

            <tbody>

                @foreach ($this->ventas as $venta)

                    <tr class="border-b">

                        <td class="p-3">
                            {{ $venta->escuela?->nombre }}
                        </td>

                        <td class="p-3">
                            {{ $venta->concepto }}
                        </td>

                        <td class="p-3">
                            ${{ number_format($venta->total, 2) }}
                        </td>

                        <td class="p-3">
                            {{ $venta->created_at?->format('d/m/Y') }}
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</x-filament-panels::page>
