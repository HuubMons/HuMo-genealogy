# Changelog

## Version 7.2.2

### NEW

- Ancestor reports: lone mother shown in mother position, thanks to Joe (#184).
- Ancestor chart: choose number of generations (3 to 8), thanks to Joe (#183).

### IMPROVED

- Fanchart image: no serialize/unserialize for PNG data.
- DbFunctions, Editor, EditorEvent, UserSettings and TreeMerge: prepared statements.
- Theme switcher: theme names are escaped.
- CmsPages, Index, ListNames, Photoalbum, StatsPersons and UserSettings models: prepared statements.
- GEDCOM export: spinner instead of progress bar, prepared statements in GedcomExport.
- Fanchart: white borders between cells.
- Ancestor sheet: rounded person boxes with spacing.
- User groups: "Role" label for Standard, Editor or Administrator option.

### BUGS

- Fresh installation fixed: installation page is reachable, no database update screen and no warnings.
- GEDCOM download: only for logged-in administrator or editor.
- Visitor IP: Cloudflare header is only trusted when the request really comes from Cloudflare.
- GEDCOM export: prepared statements.
- Source connections: prepared statement in SourceModel.
- Source page: names with quotes are shown correctly, no HTML codes in text.
