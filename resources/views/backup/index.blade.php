<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>Respaldo Control Center</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background: #f5f7fb;
        }

        .card{
            background: white;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,.08);
        }

        button{
            padding: 10px 20px;
            cursor: pointer;
            border: none;
            border-radius: 6px;
        }

        .success{
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error{
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

    </style>
</head>

<body>

    <h1>💾 Respaldo Control Center</h1>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">

        <h2>💾 Exportar respaldo</h2>

        <p>
            Descarga un archivo JSON con toda la información
            del sistema.
        </p>

        <a href="/backup/exportar">
            <button>
                💾 Exportar respaldo
            </button>
        </a>

    </div>

    <div class="card">

        <h2>📥 Importar respaldo</h2>

        <form
            action="/backup/importar"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf

            <input
                type="file"
                name="archivo"
                accept=".json"
                required
            >

            <br><br>

            <button type="submit">
                📥 Restaurar respaldo
            </button>

        </form>

    </div>

</body>
</html>