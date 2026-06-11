<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Lista</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .subtitle { font-size: 16px; color: #555; margin: 5px 0; }
        h1 { margin: 0; color: #2c3e50; }
        p { margin: 5px 0; color: #7f8c8d; }
        .info-box { background-color: #f8f9fa; border: 1px solid #ecf0f1; padding: 10px; margin-top: 15px; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #bdc3c7; padding: 10px; text-align: left; }
        th { background-color: #ecf0f1; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row { font-weight: bold; background-color: #ecf0f1; }
        .grand-total-header { font-size: 18px; color: #2c3e50; font-weight: bold; text-align: right; margin-top: -30px; }
    </style>
</head>
<body>
    <div class="header">
        @if($template && $template->logo)
            <div style="text-align: center; margin-bottom: 15px;">
                <img src="{{ $template->logo }}" style="max-height: 120px; max-width: 100%;">
            </div>
        @endif

        @if($template && $template->title)
            <h1>{{ $template->title }}</h1>
        @endif
        
        @if($template && $template->subtitle)
            <p class="subtitle">{{ $template->subtitle }}</p>
        @endif
    </div>

    <div class="info-box">
        <table style="border: none; margin: 0; width: 100%;">
            <tr>
                <td style="border: none; padding: 0;">
                    <strong>Lista:</strong> {{ $customList->title }} <br>
                    <strong>Fecha:</strong> {{ now()->format('d/m/Y H:i') }} <br>
                    <strong>Total de Productos:</strong> {{ $customList->products->count() }}
                </td>
                <td style="border: none; padding: 0; text-align: right; vertical-align: top;">
                    <div class="grand-total-header">
                        Total Final: S/ {{ number_format($grandTotal, 2) }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%; text-align: center;">#</th>
                <th style="width: 45%;">Producto</th>
                <th style="width: 15%;">Precio Un.</th>
                <th style="width: 15%;" class="text-center">Cant.</th>
                <th style="width: 20%;" class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customList->products as $item)
                @php 
                    $subtotal = $item->price * $item->pivot->quantity;
                @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->name }}</td>
                    <td>S/ {{ number_format($item->price, 2) }}</td>
                    <td class="text-center">{{ $item->pivot->quantity }}</td>
                    <td class="text-right">S/ {{ number_format($subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="4" class="text-right">TOTAL FINAL:</td>
                <td class="text-right">S/ {{ number_format($grandTotal, 2) }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>