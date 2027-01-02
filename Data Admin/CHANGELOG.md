CHANGELOG
=========
## [1.10.02] 2027-01-02
- Checked stored file paths before reading files

## [1.10.01] 2026-12-31
- Fixed import type checks on Manage Records and export pages

## [1.10.00] 2026-12-10
- Fixed stored upload path checks before reading or deleting files

## [1.9.00] 2025-10-20
- Add file export option
- Fix export for Timetable - Complete

## [1.8.00] 2025-02-10
- Gibbon v28 Compatibility

## [1.7.03] 2024-04-12
- Added school year to Find Usernames tool

## [1.7.02] 2023-10-20
- Fixed export option in Manage Records when fields have multiple relational keys

## [1.7.01] 2023-06-18
- Added Gibbon Person ID to the username finder

## [1.7.00] 2023-01-25
- Fixed importer errors for missing PasswordPolicy class

## [1.6.03] 2022-10-11
- Fixed division by zero error when reading snapshot file size
- Fixed excel filetype error in Find Usernames tool

## [1.6.02] 2022-03-21
### Refactored
- linkTop div

## [1.6.01] 2022-02-07
### Fixed
- Fixed access error when using the Export action in Manage Records
- Fixed PHP excel errors when using the Export action in Manage Records
- Fixed PHP error when using Orphaned Records action in Manage Records
- Removed unused import definitions from module folder

## [1.6.00] 2022-02-01
### Fixed
- Fixed deprecated functions for v23 compatibility. Not backwards compatible.

## [1.5.01] 2021-09-30
### Fixed
- Removed PHPExcel class, fixed Combine Similar Fields layout

## [1.5.00] 2021-09-23
### Removed
- Removed the Import from File and Import History actions, which are part of the core

## [1.4.02] 2021-06-10
### Fixed
- Refactored module, fixing session variables and adding null coalesce

## [1.4.01] - 2018-12-11
### Added
- Handle importing and exporting relational values that are CSV (eg: All Roles)

## [1.4.00] - 2018-11-09
### Added
- Gibbon v17 requirement
- PHP 7 requirement
### Fixed
- Refactored all breadcrumbs to use Page class
- Removed outdated PHPExcel file includes

## [1.3.06] - 2018-09-26
### Added
- Added application/octet-stream as a valid MIME type
- Fixed missing Find Usernames action in manifest.php
- Made the All Roles field required for all user imports

## [1.3.05] - 2018-06-11
### Added
- Added a tool to help find usernames from a spreadsheet with only names

## [1.3.04] - 2018-06-06
### Fixed
- Generated passwords for user imports are output on the final step

## [1.3.03] - 2018-05-24
### Fixed
- Restored missing skip column and custom value options post-ooification
- Improve database validation for non-existent tables

## [1.3.02] - 2018-05-04
### Added
- Updated database connections for compatability with v16 database Connection interface

## [1.3.01] - 2018-03-07
### Added
- New import type for importing parent login codes from the Meet The Teacher booking system

## [1.3.00] - 2018-02-13
### Added
- Gibbon v16 requirement: autoloader changes
- Added composer and required Symfony\Component\Yaml library
- This version is not backwards compatible with v15 or earlier

## [1.2.03] - 2017-10-16
### Fixed
- Fix v14 Form class compatibility in Combine Similar Fields

## [1.2.02] - 2017-10-16
### Added
- Gibbon v14 requirement: new Form classes
- Data Tool to help Combine Similar Fields in User, Staff and Family data
- Import types for External Assessment
### Fixed
- Updated namespaces and autoloader in module classes

## [1.2.0] - 2017-03-06
### Added
- Gibbon v13 requirement: updated importer class dependancy
- Improved internationalization: better handling of multi-byte strings
- Detects and generates an error for fields that shouldn't have spaces
- Enum field errors will display a set/subset of expected options
### Fixed
- WAMP and Windows support: now handles backslashes in directory path
- Fixed filetype detection if file extension was uppercase

## [1.1.0] - 2016-12-06
### Headlines
- Added support for importing Office Open XML (.xlsx) Excel 2007 and above
- Added support for importing BIFF 5-8 (.xls) Excel 95 and above
- Added support for importing SpreadsheetML (.xml) Excel 2003
- Added support for importing Open Document Format/OASIS (.ods)
### Significant Changes
- Export to Excel now handles relational data (eg: gives the unique name of courses, rather than the database ID)
- Importing can require additional user permission based on the type of data (optional)
- Added Manage Records page: View row counts & export whole tables
- Added import types: Markbook, Medical forms, Timetable classes, Student Notes, Special days
### Tweaks & Bug Fixes
- Adjusted the Import & Export list to group by Module
- Added custom imports folder path in Settings
- Added snapshots folder path in Settings
- Added default export file type in Settings
- Settings page checks PHPExcel compatability

## [1.0.0] - 2016-11-07
### Initial release

[Unreleased]: https://github.com/SKuipers/module-dataAdmin/compare/v1.2.03...HEAD
[1.2.03]: https://github.com/SKuipers/module-dataAdmin/compare/v1.2.02...v1.2.03
[1.2.02]: https://github.com/SKuipers/module-dataAdmin/compare/v1.2...v1.2.02
[1.2.0]: https://github.com/SKuipers/module-dataAdmin/compare/v1.1...v1.2
[1.1.0]: https://github.com/SKuipers/module-dataAdmin/compare/v1.0...v1.1
[1.0.0]: https://github.com/SKuipers/module-dataAdmin/releases/tag/v1.0
