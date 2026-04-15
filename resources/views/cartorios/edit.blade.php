<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cartório | Sistema</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f5f5f7; color: #1d1d1f; }
        .apple-card { background: white; border-radius: 18px; border: 1px solid rgba(0,0,0,0.05); }
        .input-apple { background: #fbfbfd; border: 1px solid #d2d2d7; border-radius: 12px; transition: all 0.2s; }
        .input-apple:focus { border-color: #0071e3; background: white; outline: none; ring: 2px; }
        .btn-apple { background: #0071e3; color: white; border-radius: 980px; transition: all 0.2s; }
    </style>
</head>
<body class="p-8">
    <div class="max-w-2xl mx-auto">
        <header class="mb-10">
            <a href="{{ route('cartorios.index') }}" class="text-blue-500 text-sm hover:underline">← Cancelar e voltar</a>
            <h1 class="text-4xl font-semibold tracking-tight mt-4">Editar Registro</h1>
        </header>

        <div class="apple-card shadow-sm p-8">
            <form action="{{ route('cartorios.update', $cartorio->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT') <div>
                    <label class="block text-sm font-medium text-gray-500 mb-2">Nome do Cartório</label>
                    <input type="text" name="nome" value="{{ $cartorio->nome }}" required class="w-full p-3 input-apple">
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-2">CNPJ</label>
                        <input type="text" name="cnpj" value="{{ $cartorio->cnpj }}" required class="w-full p-3 input-apple">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-2">Nome do Tabelião</label>
                        <input type="text" name="nome_tabeliao" value="{{ $cartorio->nome_tabeliao }}" required class="w-full p-3 input-apple">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-500 mb-2">Município</label>
                    <select name="municipio_id" required class="w-full p-3 input-apple">
                        @foreach($municipios as $m)
                            <option value="{{ $m->id }}" {{ $cartorio->municipio_id == $m->id ? 'selected' : '' }}>
                                {{ $m->nome }} / {{ $m->estado->sigla }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="w-full btn-apple py-4 font-semibold text-lg shadow-lg">Atualizar Registro</button>
            </form>
        </div>
    </div>
</body>
</html>