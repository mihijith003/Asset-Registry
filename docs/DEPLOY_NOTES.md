# Deploying the Asset Registry integration API (aws2.erav.lk)

Changes needed on the server for `POST /api/v1/assets` and `GET /api/v1/assets/schema` to work:

1. Deploy the latest code (new files: `app/Http/Controllers/Api/AssetApiController.php`,
   `app/Http/Middleware/ApiKeyAuth.php`, `config/asset_api.php`, the new migration; changed: `routes/api.php`,
   `app/Http/Kernel.php`, `app/Models/Asset.php`).
2. Run the migration (adds two nullable columns, `external_reference` and `source_system`, to `assets`):
   `php artisan migrate`
3. Add to the server `.env` (value supplied separately, never commit it):
   `ASSET_API_KEY=<production key>`
4. Clear cached config: `php artisan config:clear` (and `php artisan config:cache` if the server caches config).
5. The web root must point at the `public/` folder, so the API is at `https://aws2.erav.lk/api/v1/...`.
6. Check it works (expect HTTP 200 and a JSON field list; 401 means the key does not match):
   `curl -H "Authorization: Bearer <production key>" -H "Accept: application/json" https://aws2.erav.lk/api/v1/assets/schema`
