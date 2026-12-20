# Changelog

## Next version

### NEW

- In "Rename places" page: edit latitude, longitude, geocode and delete unused places (by Joe). (#173, #177)
- GEDCOM import: "SNOTE" is now supported. (#171)

### IMPROVED

- Changed Godfather into Godparent (by Joe). (#167)
- Improved links to PDF pages.
- Admin: moved page "World map" from Control to Editor menu.
- New option "Do not resize" added to image upload settings. (#48)

### BUGS

- Editor children: HTML code was shown. (#166)
- Family settings didn't work properly.
- Fix HTML codes shown after GEDCOM upload (#175).
- Fix undefined bk_names key in PDF person data (#165).
- It wasn't possible to show single persons (without family).
- Fix missing comma between residences with sources in PDF export (#129).
- Fix PHP warnings in descendant chart with incomplete data, filling the error log (#135).
- Fix subfolder selection when uploading media on servers where glob() is blocked (#135).
- Show source details (bronvermelding) also with "Show source", not only as footnote (#134).
- Drag descendant, ancestor and hourglass charts with the mouse, based on wiggal's idea (#102).
- Fix dagger and ampersand shown as HTML codes in descendant chart boxes.
