Server Turizm – Program PDF Studio 1.0.3
======================================
Independent add-on for existing STPPI program cards (tested against the card markup / CSS from Program Publishing Integration 0.4.24). Does not change any existing plugin, CSS file, database records, shortcode, or Google Sheets sync.

Kurulum / Installation
1. Eklentiler > Yeni Eklenti Ekle > Eklenti Yükle: upload this ZIP and activate.
2. Log in as a WordPress administrator and open the normal program listing page (/umre-1/).
3. Click PDF Studio at bottom right. Select and reorder programs, choose paper size, orientation, count per page and layout.
4. Choose whether to retain the displayed accordion states or open both sections in the export. Source states are restored immediately after copying.
5. Click Önizlemeyi güncelle. Check photos and layout; review any warnings.
6. Click PDF kaydet / Yazdır. In Chrome or Edge select PDF olarak kaydet, paper matching Studio selection, margins None (Studio already applies margins), scale 100, headers/footers off, background graphics on. Save.

Design
- Copies the rendered DOM and computed screen styles into a separate print iframe. It does not use a new program template, run a second query, or edit the original card CSS.
- Preserves proportional sizing by scaling whole cards. 100% in Studio means the largest size that fits; smaller percentages reduce that size further. A card never deliberately splits across pages.
- Uses native browser PDF output, without external PDF APIs or libraries. Text remains selectable when supported by the browser.
- All features are local to the authenticated administrator's browser. No new server-side data, export storage, or external service.
- Fonts and images depend on browser availability. The preview warns about missing image loads. Print color, font rendering, shadow boundaries, physical printer margins and browser rendering can differ from the screen; inspect the preview. The default 6 mm margin helps protect shadows from clipping. Use a desktop browser for the desktop card layout.

Tests
PHP lint, JavaScript syntax, Chromium fixture using supplied hub.css and STPPI-like card markup: 4 cards -> 2 A4 portrait pages at 2/page; 4 cards -> 2 landscape pages at 3/page; expanded accordions in export while source remains closed; PDF page count and A4 dimensions checked on the generated fixture. Not yet tested on the production WordPress installation or its actual fonts/images. No production files changed.

1.0.1: First program selected by default; identical computed styles shared; display:none elements and inactive modals excluded; PDF opens in separate lightweight browser tab with optional 3-page batches. Select the batch before opening the print tab. Use the print button in the tab after assets are ready.

1.0.2: Optional centered page numbers (current / total), enabled by default. A 9 mm footer zone is reserved when enabled; numbers continue across three-page batches. Keep browser-generated headers/footers off. Turn off Sayfa numaralarını göster to restore the original layout area.

1.0.3: Paper geometry uses safe integer CSS pixels; CSS zoom scales the copied card within the fixed page instead of a transform with oversized layout bounds. Paint containment prevents oversized content from shrinking the entire print sheet. Original card CSS and preview settings are unchanged.
