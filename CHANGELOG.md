# Changelog

## Next version

### NEW

### IMPROVED

- Outline report: nicer layout with generation blocks.

### BUGS

- Do not trust visitor IP headers that can be faked (HTTP_CLIENT_IP, HTTP_X_FORWARDED_FOR); use Cloudflare header or remote address.
- Admin always sees the full website, also when the website is limited because of too many visitors (#164).
- GEDCOM download: only .ged files from the gedcom folder can be downloaded, no other files.
