# Home sheet: first Saudi destination override (2026-12-02)

Sheet-only change; no WordPress plugin or Apps Script modification.

## Column contract

| Column | Header | Role |
|---|---|---|
| AO | Logo | Existing business field |
| AP | ST Source UUID | Reserved; exact header in AP1 |
| AQ | ST Program ID | Reserved; exact header in AQ1 |
| AR | İlk Varış | New operator dropdown |
| AS | Empty in latest screenshot | Not required |

Preserve existing AP/AQ values. Do not insert columns before or between these positions, rename technical headers, regenerate UUIDs, or manually fill blank program IDs. Protect the technical columns while retaining the script runner's write access. Hide them if desired.

The earlier attempt used AP and triggered the existing safety guard: `Sync hatası: Home AP/AQ teknik sütunları değişmiş.` The latest operator screenshot shows AP/AQ back in their expected positions and AR holding the route dropdown. The screenshot cannot establish that all original identifiers are intact; verify against version history if any uncertainty remains. The operator confirmed successful Sync on 2026-12-02. The live sheet and website have not been independently inspected.

## Formula and dropdown

Paste the exact formula from [Home-K3-formula.txt](Home-K3-formula.txt) into Home!K3. It uses semicolon separators and reads AR3:AR. Keep the spill range clear. Configure a single-selection dropdown in Home!AR3:AR1011 (extend as needed) with Otomatik, Mekke, Medine, Başka Ülke. Blank and Otomatik keep the previous shorter-stay-is-Medine heuristic. For equal lengths, the new formula defaults to Mekke first rather than omitting city names.

Mekke and Medine explicitly choose the first Saudi destination. For four nonempty dates, the first leg is assigned to the country/city name in L (fallback Başka Ülke), then the same Saudi ordering logic applies. Başka Ülke is not a separate routing algorithm: it behaves like Otomatik; the extra leg is determined by four dates, not this dropdown choice. Dates must be valid spreadsheet dates in chronological order. In display/export use dd.MM.yyyy consistently.

## Acceptance example

Program R2: departure 01.03.2027; transfer 08.03.2027; return 13.03.2027.
Select Medine in AR of the R2 row. Expected K output:
```
12 Gece 13 Gün
7 Gece Medine, 5 Gece Mekke
```
With Otomatik or Mekke, the same dates produce 7 Gece Mekke, 5 Gece Medine. Other rows can retain Otomatik/blank. Verify K and the website after Sync. The formula is recorded as supplied in the conversation, not independently executed in live Sheets. No changes to source identifiers or production data are part of this Git commit.
