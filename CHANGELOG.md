# Changelog

## Next version

### IMPROVED

- GEDCOM import: changed date is kept, CREA date is used if CHAN is empty (#188).
- TreeIndex and Maps models: prepared statements.
- Name fields: < and > are cleaned in names, thanks to Joe.
- Hover menus: wait briefly before closing, thanks to Joe (#192).

### BUGS

- PDF: marriage text was missing if there was no family source (#189).
- GEDCOM import: FACT with only a TYPE (for example Erkenning) was not shown.
