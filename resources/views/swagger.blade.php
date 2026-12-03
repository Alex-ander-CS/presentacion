
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Clinica Odontologica | Swagger UI</title>

    <link rel="stylesheet"
          href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css">

    <style>
        body {
            margin: 0;
            background: #f8f9fa;
        }

        .project-header {
            background: #142b45;
            color: white;
            padding: 25px 40px;
            font-family: Arial, sans-serif;
        }

        .project-header h1 {
            margin: 0 0 10px;
            font-size: 28px;
        }

        .project-header p {
            margin: 0;
            font-size: 15px;
        }
    </style>
</head>

<body>

    <header class="project-header">
        <h1>Clinica Odontologica</h1>
        <p>
            Tema 04 - API REST Avanzada,
            Documentacion y Versionamiento
        </p>
    </header>

    <div id="swagger-ui"></div>

    <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js"></script>

    <script>
        window.onload = function () {
            SwaggerUIBundle({
                url: "/docs/api.json",
                dom_id: "#swagger-ui",
                deepLinking: true,
                displayRequestDuration: true,
                persistAuthorization: false,
                docExpansion: "list",
                filter: true,
                validatorUrl: null
            });
        };
    </script>

</body>

</html>
