
<?php

use Dedoc\Scramble\Http\Middleware\RestrictedDocsAccess;

return [

    'api_path' => 'api',

    'api_domain' => null,

    'export_path' => 'api.json',

    'cache' => [
        'key' => 'scramble.openapi',
        'store' => 'file',
    ],

    'openapi_version' => \Dedoc\Scramble\OpenApiVersion::V3_1,

    /*
    |--------------------------------------------------------------------------
    | Informacion de la API
    |--------------------------------------------------------------------------
    */

    'info' => [
    'version' => '2.0.0',

    'description' => <<<'MARKDOWN'
API REST del sistema **Clinica Odontologica**.

### Tema 04
API REST Avanzada, Documentación y Versionamiento.

### Funcionalidades

- Gestión de categorías de inventario.
- Operaciones GET, POST, PUT, PATCH y DELETE.
- Manejo de estados HTTP.
- Autenticación mediante Laravel Sanctum.
- Control de roles y permisos.
- Paginación, búsqueda y ordenamiento.
- Versionamiento API REST V1 y V2.
- Documentación automatizada con OpenAPI y Swagger.
MARKDOWN,
],

    'ui' => [
        'title' => 'Clinica Odontologica - API REST',
    ],

    /*
    |--------------------------------------------------------------------------
    | Herramientas de desarrollo
    |--------------------------------------------------------------------------
    */

    'dev_tools' => [
        'enabled' => env('SCRAMBLE_DEV_TOOLS', env('APP_DEBUG', false)),
    ],

    'renderer' => 'elements',

    'renderers' => [

        'elements' => [
            'view' => 'scramble::docs',
            'theme' => 'light',
            'hideTryIt' => false,
            'hideSchemas' => false,
            'logo' => '',
            'tryItCredentialsPolicy' => 'include',
            'layout' => 'responsive',
            'router' => 'hash',
        ],

        'scalar' => [
            'view' => 'scramble::scalar',
            'cdn' => 'https://cdn.jsdelivr.net/npm/@scalar/api-reference',
            'theme' => 'laravel',
            'proxyUrl' => 'https://proxy.scalar.com',
            'darkMode' => false,
            'showDeveloperTools' => 'never',
            'agent' => ['disabled' => true],
            'credentials' => 'include',
        ],

        'fabric' => [
            'view' => 'scramble::fabric',
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Configuracion de servidores
    |--------------------------------------------------------------------------
    */

    'servers' => null,

    'enum_cases_description_strategy' => 'description',

    'enum_cases_names_strategy' => false,

    'enum_cases_auto_description_strategy' => false,

    'flatten_deep_query_parameters' => true,

    /*
    |--------------------------------------------------------------------------
    | Middleware de documentacion
    |--------------------------------------------------------------------------
    */

    'middleware' => [
        'web',
        RestrictedDocsAccess::class,
    ],

    'extensions' => [],

    /*
    |--------------------------------------------------------------------------
    | Autenticacion Bearer Token
    |--------------------------------------------------------------------------
    */

    'security_strategy' => \Dedoc\Scramble\SecurityDocumentation\MiddlewareAuthSecurityStrategy::class,

];
