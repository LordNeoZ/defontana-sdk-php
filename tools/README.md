# tools/

Scripts internos para regenerar los servicios PHP a partir del OpenAPI de Defontana.

| Archivo                | Propósito                                                                |
| ---------------------- | ------------------------------------------------------------------------ |
| `swagger.json`         | Snapshot del Swagger oficial (`https://api.defontana.com/swagger/v1/swagger.json`). Versionado para que el build sea reproducible. |
| `parse_swagger.js`     | Lee `swagger.json` y genera `endpoints.json` (intermedio) + un dump legible en stdout. |
| `generate_services.js` | Lee `endpoints.json` + `swagger.json` y reescribe `../src/Service/<Tag>Service.php`. |

## Regenerar

```bash
# 1. Refrescar snapshot del Swagger
curl -sS https://api.defontana.com/swagger/v1/swagger.json -o tools/swagger.json

# 2. Regenerar endpoints.json
node tools/parse_swagger.js > /dev/null

# 3. Regenerar servicios PHP
node tools/generate_services.js
```

Lo que **NO** se regenera (escrito a mano):

- `src/Client.php`
- `src/Config.php`
- `src/Auth/AuthManager.php`
- `src/Http/HttpClient.php`, `HttpResponse.php`
- `src/Exception/*.php`
- `src/Service/AbstractService.php`
- `src/Service/AuthService.php`

Si Defontana agrega un nuevo **tag** al Swagger, hay que añadir manualmente el getter en `Client.php` (por ejemplo, `public function nuevoTag(): NuevoTagService { ... }`).
