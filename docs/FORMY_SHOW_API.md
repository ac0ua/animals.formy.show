# formy.show API Reference (for animals.formy.show)

`animals.formy.show` connects to `formy.show` both server-side (via `api/lib/formy_show_client.php`) and from the browser (via `src/api/formyShowApi.js` and local PHP proxy endpoints).

## Base URLs

- **Local (XAMPP):** `http://127.0.0.1/formy.show/api`
- **Production:** `https://formy.show/api`

Override in `api/config.local.php`:
```php
'formy_show' => [
    'api_base_url' => 'http://127.0.0.1/formy.show/api',
    'web_base_url' => 'http://localhost/formy.show',
    'service_api_key' => '<shared-secret-from-formy-show-config>',
],
```

## Key Endpoints Used

### Shows Directory (`GET /shows.php`)
- List/search shows: `?q=&state=&region=&event_type=&species=&limit=48&offset=0`
- Single show detail: `?id=<formy_show_id>` or `?slug=<show_slug>`
- Directory stats: `?action=stats`

### Show Tours (`GET /tours.php`)
- Public tours: `?q=&tour_type=&show_id=&limit=`
- User tours: `?mine=1` (with `fms_session` cookie)
- Tour detail: `?id=<tour_id>` or `?slug=<tour_slug>`

### Federated Account Auth (`GET / POST /auth.php`)
- Current browser session: `GET /auth.php?action=me&include_tours=1`
- Service-to-service actions (via `X-Service-Key` header):
  - `verify_token`
  - `service_login`
  - `service_register`
  - `service_logout`
