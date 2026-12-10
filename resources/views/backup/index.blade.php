<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Respaldo Control Center</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            max-width: 700px;
            margin: 50px auto;
            padding: 20px;
        }

        .card{
            padding:20px;
            border:1px solid #ddd;
            border-radius:10px;
            margin-bottom:20px;
        }

        button{
            padding:10px 20px;
            cursor:pointer;
        }

    </style>
</head>
<body>

    <h1>💾 Respaldo Control Center</h1>

    <div class="card">

        <h2>Exportar respaldo</h2>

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

        <h2>Importar respaldo</h2>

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
