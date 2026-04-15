<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cartórios | Sistema</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        /* Base do Design Apple */
        body { 
            font-family: 'Inter', sans-serif; 
            /* Gradiente azulado para dar contraste ao vidro */
            background: radial-gradient(circle at top right, #e0f2fe, #f5f5f7);
            background-attachment: fixed;
            min-height: 100vh;
            color: #1d1d1f; 
            -webkit-font-smoothing: antialiased;
        }

        /* Efeito de Vidro (Glassmorphism) */
        .apple-card { 
            background: rgba(255, 255, 255, 0.45); 
            backdrop-filter: blur(20px) saturate(180%); 
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-radius: 22px; 
            border: 1px solid rgba(255, 255, 255, 0.7); 
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        }

        /* Botão Azul Premium */
        .btn-apple { 
            background: linear-gradient(180deg, #0077ed 0%, #0071e3 100%); 
            color: white; 
            border-radius: 980px; 
            box-shadow: 0 4px 12px rgba(0, 113, 227, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .btn-apple:hover { 
            background: #0077ed; 
            transform: scale(1.02) translateY(-1px);
            box-shadow: 0 6px 20px rgba(0, 113, 227, 0.4);
        }

        .btn-apple:active { transform: scale(0.97); }

        /* Ajustes na Tabela */
        .table-header { background: rgba(0, 0, 0, 0.02); }
        tr:hover { background: rgba(255, 255, 255, 0.3); transition: background 0.2s; }
    </style>
</head>
<body class="p-8">
    <div class="max-w-5xl mx-auto">
        <header class="flex justify-between items-center mb-10">
            <h1 class="text-4xl font-semibold tracking-tight">Cartórios</h1>
            <a href="{{ route('cartorios.create') }}" class="btn-apple px-6 py-2.5 text-sm font-medium">Novo Registro</a>
        </header>

        <div class="apple-card shadow-sm overflow-hidden">
            <table class="w-full text-left">
                <thead class="table-header">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold uppercase text-gray-400">Nome</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase text-gray-400">CNPJ</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase text-gray-400">Localização</th>
                        <th class="px-6 py-4 text-xs font-semibold uppercase text-gray-400 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($cartorios as $cartorio)
                        <tr class="transition-colors">
                            <td class="px-6 py-5 font-medium text-lg text-gray-800">{{ $cartorio->nome }}</td>
                            <td class="px-6 py-5 text-gray-500">{{ $cartorio->cnpj }}</td>
                            <td class="px-6 py-5 text-gray-400 text-sm">
                                {{ $cartorio->municipio->nome }} / {{ $cartorio->municipio->estado->sigla }}
                            </td>
                            <td class="px-6 py-5 text-right space-x-4">
                                <a href="{{ route('cartorios.edit', $cartorio->id) }}" class="text-blue-500 hover:text-blue-700 font-medium text-sm">Editar</a>
                                
                                <form action="{{ route('cartorios.destroy', $cartorio->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600 text-sm" onclick="return confirm('Tem certeza que deseja apagar?')">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-20 text-center text-gray-400 italic">Nenhum cartório encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>