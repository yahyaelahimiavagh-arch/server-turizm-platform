# Server Turizm — production recovery checkpoint, 2026-12-02

This snapshot is based on the existing 2026-11-17 recovery branch. It is an archival source checkpoint, not a deployment or a merge into main. The operator reported successful resolution of the duplicate child notes and successful PDF export. No live deployment was performed by this commit.

## Release source
- release/program-publishing-integration-0.4.24/: exact extracted source of the delivered Child Notes Hotfix ZIP (17 files). Filters repeated inclusions out of the child accordion, preserves multiline notes and existing publication gates on the 0.4.23 to 0.4.24 upgrade. Original assets unchanged.
- release/program-pdf-studio-1.0.3/: exact extracted source of the delivered Print Fix ZIP (4 files). Includes 1.0.0 layout controls and original-card capture, 1.0.1 lightweight isolated print tab and optional batches, 1.0.2 optional continuous page numbers, 1.0.3 print scaling and centering fix. No original program CSS changes.

The latest versions supersede the earlier PDF Studio builds; this checkpoint does not contain separate copies of each intermediate ZIP. The release folders preserve source, not packaged ZIP bytes.

## Packaging
For WordPress ZIP installation, package each source directory under its original folder name:
- server-turizm-program-publishing-integration-v0.4.9-temporal-recovery-hotfix
- server-turizm-program-pdf-studio

Do not deactivate/delete the existing publishing plugin before an in-place replacement. PDF Studio is independent, administrator-only, and does not alter Google Sheets or program records.

## Program 239: sheet-only correction
The transfer date was entered as 3.1.2027 instead of 03.01.2027. The existing Sync2 date parser requires an exact round trip using d.m.Y, Y-m-d, or d/m/Y. It rejects the unpadded form and omits the transfer segment. The operator corrected the sheet. Expected timeline: 24.12.2026 departure, 03.01.2027 transfer, 06.01.2027 return. Keep sheet dates consistently formatted dd.MM.yyyy. No Sync2, Apps Script, Google Sheets formula, database, or other plugin code is changed by this checkpoint.

## Verification
All 21 release source file Git blob hashes match the delivered local ZIP entries. Operator acceptance is based on the conversation; the live WordPress environment and sheet are not independently reverified here. Main remains unchanged.

## Home sheet: İlk Varış (AR)
A subsequent sheet-only configuration update adds manual Saudi destination ordering via Home!AR and the revised Home!K3 formula. AP/AQ remain reserved. See [configuration notes](google-sheets/README.md) and [exact formula](google-sheets/Home-K3-formula.txt). The plugin release source is unchanged; the operator confirmed successful Sync on 2026-12-02; no independent live-site verification was performed.
