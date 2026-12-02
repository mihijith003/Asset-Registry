# Asset Registry Integration API (v1)

Push assets from your system into the Asset Registry. Each push creates one asset and returns the
registry's own `asset_code`.

- **Base URL:** `https://<our-host>/api/v1`
- **Auth:** `Authorization: Bearer <API key>` (we send you the key privately). Missing/wrong key -> `401`.
- **Format:** JSON. Send `Content-Type: application/json` and `Accept: application/json`.
- Optional header `X-Source-System: <your-system-name>` is stored on the asset for traceability.

## 1. Get the field list and valid codes

`GET /assets/schema` returns the fields, and the live list of asset type / sub type codes and financial
years. Call it first so you map your data to valid codes.

## 2. Create an asset

`POST /assets`

| Field | Type | Required | Notes |
|---|---|---|---|
| external_reference | string(100) | yes | Your unique id. Re-sending the same value never creates a duplicate. |
| asset_type_code | string | yes | From `/assets/schema`, e.g. `EL` |
| asset_sub_type_code | string | yes | Must belong to that type, e.g. `LAP` |
| cost | decimal | yes | >= 0 |
| useful_life_months | integer | yes | 1-600 |
| monthly_depreciation | decimal | yes | >= 0.01; `monthly_depreciation x useful_life_months` must not exceed `cost` |
| brand_name | string(100) | no | Matched to an existing brand by name, else kept as text |
| model | string(100) | no | |
| purchase_date | date | no | `YYYY-MM-DD` |
| financial_year | string | no | One of the values in `/assets/schema`, e.g. `2026/2027` |
| supplier | string(150) | no | |
| po_reference | string(100) | no | |
| invoice_reference | string(100) | no | |
| location | string(150) | no | |
| comments | string(1000) | no | |

Example:

```json
{
  "external_reference": "ERP-000123",
  "asset_type_code": "EL",
  "asset_sub_type_code": "LAP",
  "brand_name": "Dell",
  "model": "Latitude 5440",
  "purchase_date": "2026-11-20",
  "financial_year": "2026/2027",
  "supplier": "ABC Traders",
  "po_reference": "PO-889",
  "invoice_reference": "INV-4471",
  "cost": 250000.00,
  "useful_life_months": 48,
  "monthly_depreciation": 5208.33
}
```

### Responses

| Status | Meaning |
|---|---|
| `201` | Created: `{"created":true,"asset":{"id":38,"asset_code":"EL-LAP-010","external_reference":"ERP-000123","cost":"250000.00","residual_value":"0.01"}}` |
| `200` | `external_reference` already registered; returns the existing asset with `"created":false` (safe to retry) |
| `401` | Bad or missing API key |
| `422` | Validation failed: `{"message":"...","errors":{"field":["reason"]}}`, nothing was created |
| `429` | Rate limit (120 requests/minute) |

Retrying after a timeout or `5xx` is safe as long as you resend the same `external_reference`.

## Our side (set-up)

1. Run `php artisan migrate` (adds `external_reference` and `source_system` to `assets`).
2. Set `ASSET_API_KEY=<long random string>` in `.env`. The API stays disabled while it is empty.
3. Use HTTPS in production.
