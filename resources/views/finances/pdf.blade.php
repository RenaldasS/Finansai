<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Finansų Ataskaita</title>
    <style>
        body { 
            font-family: sans-serif; 
            color: #333; 
            font-size: 14px;
            padding: 20px;
        }
        .header { 
            text-align: center; 
            margin-bottom: 30px; 
        }
        .header h2 {
            margin-bottom: 5px;
            color: #1f2937;
        }
        .header p {
            margin: 0;
            color: #6b7280;
            font-size: 12px;
        }
        .summary-box { 
            margin-bottom: 30px; 
            border: 1px solid #e5e7eb; 
            padding: 15px; 
            background-color: #f9fafb;
            border-radius: 8px;
        }
        .summary-item { 
            margin-bottom: 8px; 
            font-size: 16px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px;
        }
        th, td { 
            border: 1px solid #e5e7eb; 
            padding: 10px; 
            text-align: left; 
        }
        th { 
            background-color: #f3f4f6; 
            color: #374151;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .income { 
            color: #16a34a; 
            font-weight: bold;
        }
        .expense { 
            color: #dc2626; 
            font-weight: bold;
        }
    </style>
</head>
<body>

    <!-- Elementas, kurį fone nuskenuos ir pavers dokumentu -->
    <div id="invoice-scope">
        <div class="header">
            <h2>Finansinės Veiklos Ataskaita</h2>
            <p>Sugeneruota: {{ now()->format('Y-m-d H:i') }}</p>
        </div>

        <div class="summary-box">
            <div class="summary-item"><strong>Bendros pajamos:</strong> <span class="income">{{ number_format($totalIncome, 2) }} €</span></div>
            <div class="summary-item"><strong>Bendros išlaidos:</strong> <span class="expense">{{ number_format($totalExpense, 2) }} €</span></div>
            <div class="summary-item"><strong>Galutinis likutis:</strong> <span class="{{ $balance >= 0 ? 'income' : 'expense' }}">{{ number_format($balance, 2) }} €</span></div>
        </div>

        <h3>Visi finansiniai įrašai</h3>
        <table>
            <thead>
                <tr>
                    <th>Tipas</th>
                    <th>Kategorija</th>
                    <th>Suma</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($finances as $f)
                <tr>
                    <td class="{{ $f->type == 'income' ? 'income' : 'expense' }}">
                        {{ $f->type == 'income' ? 'Pajamos' : 'Išlaidos' }}
                    </td>
                    <td>{{ $f->category->name ?? '-' }}</td>
                    <td>{{ number_format($f->amount, 2) }} €</td>
                    <td>{{ $f->date }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Naudojame oficialią ir saugią CDN versiją fone veikiančiam siuntimui -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        window.onload = function() {
            var element = document.getElementById('invoice-scope');
            
            var configuration = {
                margin:       15,
                filename:     'finansu-ataskaita.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2 },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            // Vykdome visiškai automatinį atsisiuntimą fone, be jokių dialogų langų!
            html2pdf().set(configuration).from(element).save().then(function() {
                // Kai failas paruošiamas siuntimui, vartotojas iškart grąžinamas atgal
                window.location.href = "{{ route('finances.index') }}";
            });
        }
    </script>

</body>
</html>