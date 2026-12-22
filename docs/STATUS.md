# Project Status

**Last updated: 2026-12-19.** Update this file when something here changes — it is the first
thing to read when picking the project back up.

Environment and deploy details are in [`OPERATIONS.md`](./OPERATIONS.md); architecture and
conventions in [`CLAUDE.md`](../CLAUDE.md).

---

## Where Rivergate stands

Property #1 of 10. **Live at `https://rivergatenj.com`** since the 2026-10-01 domain cutover
(see "Domain cutover" below).

- Theme **1.18.4** (2026-10-24): sends as `Rivergate@spgnj.com`, so FluentSMTP uses the Rivergate
  connection, and lead emails can be BCC'd through the `sterling_lead_bcc` network option
  (OPERATIONS → Mail). Same as Bellclair 1.1.4.
- Theme **1.18.3** (2026-10-23, deployed and purged): a network-wide **Email settings** switch on Network Admin
  → Users → Edit gives a user FluentSMTP access on every site. Same as Bellclair 1.1.3.
- Theme **1.18.2** (2026-10-23, deployed and purged): one FluentSMTP configuration for the whole network, and an
  Editor granted `sterling_manage_email` can configure it (OPERATIONS → Mail). Same as Bellclair 1.1.2.
- Theme **1.18.1** (2026-10-23, deployed and purged) serves amenity and floor-plan images from wp-admin
  entries at full size (the live plan drawings are 2000px and were served at 1024), and raises the
  amenities block's default limit from 8 to 12 so all ten show once they move into wp-admin.
- Theme **1.18.0** (2026-10-22, deployed and purged 2026-10-23) saves every form submission as a **Lead** in
  wp-admin before emailing it, and swaps the forms' nonce for a honeypot + 3-second check. See
  OPERATIONS → Mail → "Leads". Same change as Bellclair 1.1.0.
- Theme **1.17.3** (2026-10-12, live and purged 2026-10-14) keeps the open mobile menu clear
  of the logo bar. Varnish had been serving logged-out visitors a 42-hour-old page that still
  loaded the 1.17.2 CSS until it was purged.
  Details: On phones up
  to ~760px of visible height (iPhone Safari) the centred overlay overflowed upward and the first
  link sat under the logo. It also stops pages scrolling sideways on narrow phones (the homepage
  was 12px too wide at 390px). Same fix as Bellclair 1.0.1; CSS-only, in a new `global.css`
  section 29.
- Theme **1.17.2** (2026-10-02) renames "Full-Time Onsite Maintenance" to "Onsite Maintenance"
  at the client's request and adds a full-bleed rule between the homepage gallery teaser and the
  neighborhood section, which both sit on the blue field and had run together. The rule is
  CSS-only (`.feature + #neighborhood` in `global.css` section 7), so no page content changed.
- Theme **1.17.0** adds search and sharing metadata (`inc/seo.php`; see "Search (SEO)" below).
  1.16.6 removed the users sitemap and 1.16.7 swapped the WordPress favicon for the logo's square
  mark (`assets/images/site-icon/`, served through the `get_site_icon_url` filter, so a
  Customizer Site Icon still overrides it)
- All **16 client edits** requested by Andrew Zuckerman (8/26) and Nina Chichelo (8/18) are
  implemented and live — verified against the rendered page, not just the commits
- The homepage, amenities, floor plans, gallery, neighborhood and contact sections are all built
  as native block patterns + dynamic blocks

Bellclair (below) is property #2. Riverbend (below that) is property #3, live at riverbendatflorhampark.com since 2026-11-30.
The Arden (below that) is property #4: its coming-soon splash is live at theardennj.com since 2026-12-09, with Search Console verified and its inquiry emails delivering through its own mail connection (fixed the same evening); its full-site preview (`preview-full/`) went to Nina as round 1 on 2026-12-19. The other
six have not been started. Everything in
`OPERATIONS.md` and the conventions in `CLAUDE.md` is written to be inherited by those forks.

---

## Where Bellclair stands

Property #2 of 10: **Bellclair at Montclair**, Montclair NJ. **Live at `https://bellclair.com`** since the 2026-10-15 domain cutover (see "Domain cutover — bellclair.com" below). Indexed since 2026-10-15; Search Console verified by HTML tag (theme 1.0.5). Brief: Nina Chichelo's email
"Next Website: Bellclair" (8/17/26, cc Andrew Zuckerman). Bellclair has never had its own site,
only a page on sterlingpropertiesnj.com.

**Static preview built** (2026-09-30, branch `feature/bellclair-preview`) in
`bellclair-montclair/preview/`: a one-page homepage plus Residents, Availability and Gallery. It
is named `preview/`, not `preview-1/`, at John's request. Hosted on Vercel at
`https://bellclair-montclair-preview.vercel.app/` (see "Vercel" below).

- `bellclair-montclair/theme/bellclair-montclair/` is now the **full WordPress theme** (see
  "WordPress fork" below). The preview still links to its `global.css` and images, so the
  preview and the theme share one stylesheet.
- `global.css` is Rivergate's stylesheet re-skinned by a scripted, exact-match transform. The
  scheme is inverted: Rivergate is blue-dominant, Bellclair is a light ivory field with black
  bands. Its header comment and section 4 explain the difference, and all Bellclair-only
  styles are in section 29. **A new dark band must be added to both selector lists in
  section 4**, the inverse of the white-surface trap in Rivergate.
- The preview carries no layout CSS of its own. `preview.css` is just the preview badge, and
  all shared behaviour is in `preview/site.js`. So OPERATIONS trap 5 (preview inline rules
  beating theme media queries) cannot happen here.
- Brand: `Bellclair-BrandGuidelines_C01.pdf` (New World Group). Its palette is in `:root`.
  Gold and copper fail contrast as small text, so eyebrows and links use a deepened bronze
  (`--color-primary #7A5719`). Gold is used only for fills, rules and icons.

**Client edits (2026-10-08, branch `feature/bellclair-client-edits`).** Applied from John's list
using the SharePoint share, now synced locally (`07_Assets/Bellclair (Montclair, NJ)`):
- **Hero video + film.** Hero = VTC "Wide_Silent" cut trimmed to 2.8–83.7 s (title card and
  end card removed). That cut has **no** interview shots; Andrew appears only in the v9 FINAL,
  which plays with sound in the "Watch the Film" lightbox. Encodes and commands are in
  `assets/video/README.txt` (hero 13.7 MB desktop / 8.7 MB 720p for phones, film 34.7 MB).
- **Floor plans.** Eight plans from "Updated Floorplans/JPG", smallest → largest: Calloway 745,
  Armstrong 775, Holloway 825 (loft), Basie 850, Dorsey 1,075, Ellington 1,125, Duplex 1,300,
  Fitzgerald 1,383. The one-bedroom placeholder is gone. Data is `PLANS` in `preview/site.js`.
  Armstrong has a Matterport tour (`PVaodWhQSWT`). Matterport's own titles confirm Dorsey =
  `hrsGWLg4gYT` and Ellington = `ah1D28hoCbj`; the "Dorsey NDR Matterport.docx" on SharePoint
  wrongly lists Ellington's link.
- **Amenities.** Landscaped Grounds → EV Chargers (photo is a ChargePoint frame from the film).
  Added "24/7 On-Site Maintenance", as the client requested; the Residents card says the same.
- **Photos.** Residences are **renovated units only**. On SharePoint, **"NDR" folders are the
  un-renovated units** (beige granite, tile kitchens, almond tub surrounds); the renovated
  finish (white shaker uppers, dark lowers, white quartz) is in "Armstrong (1 BR)",
  "Ellington (2 BR)", "Calloway (8 Bell Street)", "Halloway24" and the six `DSC0562x–5651`
  frames at the end of "Dorsey NDR". Every previous residence photo was from an NDR unit and
  has been replaced. Virtually staged shots are captioned as such. Skipped: the "(Edited)" and
  "(Golden Hour)" exterior PNGs (AI-edit mark, fabricated sky).
- **Gallery** opens with the film, then Residences, Building & Amenities, Exterior, and
  Around Montclair (stills from the silent cut).

**WordPress fork — running locally (2026-10-12, branch `feature/bellclair-wordpress`).** Not on
production yet; that waits for John's go-ahead. Theme **1.0.0**, forked from Rivergate 1.17.2.
- **Local site:** blog 3, `http://sterling-network.local/bellclair-montclair/`. The theme is a
  directory junction from `wp-content/themes/bellclair-montclair` into the repo, like Rivergate's,
  and is enabled for that site only (not network-wide). Pages: Home (front page), Availability,
  Gallery, Residents — each inserted from its composite pattern on the Block Canvas template.
  There are no Amenities, Floor Plans, Contact or Location pages; those live on the homepage.
- **Re-prefixed throughout:** `bellclair_` functions, `BELLCLAIR_` constants, `bellclair/*` blocks,
  `is-style-bellclair-*` buttons, `bc_amenity` / `bc_floor_plan` CPTs, `group_bc_*` ACF groups.
- **New vs Rivergate:** a `bellclair/film-frame` block and film modal (any `[data-film]` opens
  it); the hero takes a second, phone-sized video; the floor-plan panel shows the building, a
  "3D Tour" tag, a Laundry row and a "drawing coming soon" placeholder (Duplex); the map uses
  Bellclair styling, walking directions and an OpenStreetMap fallback. ACF gained `plan_where`
  and `plan_laundry` plus `leasing` / `cat` icon choices. Dropped as unused: the `amenity-cards`
  and `plan-cards` blocks and the Amenities / Floor Plans / Contact / Location page patterns.
- **Data is in code, as on Rivergate:** the seven amenities and eight plans are the fallback lists
  in `blocks/_shared.php`, and the neighborhood places and times are in the explorer's
  `render.php`. Trap 8 applies — create CPT entries all at once or not at all.
- **Spacing:** `global.css` section 2 cancels WordPress's default 24px block gap
  (`:root :where(.is-layout-flow) > *`), which otherwise added up to ~100px per section over the
  approved preview. Rivergate still has the gap. After this, every page measures within 0.5% of
  the preview's height at desktop and phone widths.
- **QA (2026-10-12, Playwright + Edge):** no console errors; every asset 200; all four pages open
  in the block editor with zero invalid blocks; tour form and pop-up both deliver to
  `bellclaire@spgnj.com` (Local's Mailpit). The map shows the OpenStreetMap fallback locally
  because the Maps key refuses `sterling-network.local`.
- **Found on the way, Rivergate:** `patterns/parts/communities.php` has an HTML comment inside
  the block markup, which makes the editor flag that group as invalid ("unexpected content").
  Fixed in Bellclair's copy; Rivergate's homepage likely shows the warning. Not yet fixed there.

**Live on the staging host (2026-10-12), no domain yet.** Production blog 3:
`https://wordpress-1661870-6622382.cloudwaysapps.com/bellclair-montclair/`.
- Search engines are discouraged (`blog_public` 0; pages carry `noindex, nofollow`). The staging
  host's certificate covers only rivergatenj.com, so browsers warn before showing the site — fine
  for internal review, not something to send the client.
- Theme 1.0.0 deployed by `deploy-bellclair.yml` (PR #34) and enabled for blog 3 only. Secrets
  `BELLCLAIR_THEME_PATH` and `BELLCLAIR_SITE_URL`; the workflow refuses any path not ending in
  `/themes/bellclair-montclair`. Its first run failed only the smoke test because the pages did
  not exist yet; the re-run was green.
- `acf-json/` copied by hand from `main`; ACF registers both groups, including `plan_where` and
  `plan_laundry`.
- Pages 6–9 (Home, Availability, Gallery, Residents) inserted from their patterns via
  `~/premigration/bellclair-setup/setup-pages.php`; Home is the front page. Varnish purged.
- QA on production (Playwright + Edge): no console errors or failed requests, all 56 assets 200,
  page heights identical to local, all four pages valid in the block editor. The Google map
  renders there (the key already allows the Cloudways host).
- **Forms:** both are addressed to `bellclaire@spgnj.com`. SMTP is configured (see "Mail" below),
  but no Bellclair form has been test-submitted on production yet.
- Theme **1.1.4** (2026-10-24): sends as `Bellclaire@spgnj.com`, so FluentSMTP uses the Bellclair
  connection; before this, Bellclair mail would have gone out as "Rivergate Website". Lead emails
  can be BCC'd through `sterling_lead_bcc`, as on Rivergate 1.18.4.
- Theme **1.1.3** (2026-10-23, deployed and purged): the network-wide Email settings switch, as on Rivergate
  1.18.3.
- Theme **1.1.2** (2026-10-23, deployed and purged): network-wide FluentSMTP settings and the
  `sterling_manage_email` grant, as on Rivergate 1.18.2.
- Theme **1.1.1** (2026-10-23, deployed and purged): amenity and floor-plan images from wp-admin
  entries at full size, and an amenities limit of 12; groundwork for moving both lists into wp-admin.
- Theme **1.1.0** (2026-10-22, deployed and purged 2026-10-23): submissions are saved as **Leads** in wp-admin
  before they are emailed, so nothing is lost while SMTP is unconfigured; the nonce is replaced by
  a honeypot + 3-second check. See OPERATIONS → Mail → "Leads". Same change as Rivergate 1.18.0.
- **Backup** taken before any of this:
  `~/premigration/bellclair-setup/network-before-bellclair-2026-10-13-0203.sql`.

**Domain cutover — bellclair.com (2026-10-15).**
- DNS (GoDaddy, registered 2026-10-12): `@` A → `142.93.71.107`; `www` CNAME → `@`. Nina made the
  change; GoDaddy's parked A records are gone.
- John changed site 3's URL in Network Admin: `wp_blogs` domain `bellclair.com`, path `/`, and
  `home`/`siteurl` `https://bellclair.com`.
- Cloudways: `bellclair.com` and `www.bellclair.com` added under Domain Management (primary stays
  rivergatenj.com). The Let's Encrypt certificate was reissued with **all four names** —
  rivergatenj.com, www.rivergatenj.com, bellclair.com, www.bellclair.com — issued 2026-10-15,
  expires 2027-01-13, auto-renewal on. Saving the domain list reissues it; "Renew Now" is not
  needed. **Any future property domain must be added to this same list, keeping the others.**
- Page content: 56 staging URLs on the four live pages (114 in total, counting revisions and the
  trashed starter content) were rewritten with
  `wp search-replace 'https://wordpress-1661870-6622382.cloudwaysapps.com/bellclair-montclair'
  'https://bellclair.com' --skip-columns=guid --precise`. The JSON-escaped form had 0 matches,
  nothing remained in postmeta or options, and 0 references remain. Varnish purged for all three
  hostnames.
- `BELLCLAIR_SITE_URL` set to `https://bellclair.com`, so the smoke test no longer skips the
  certificate check. A manual workflow run after the cutover was green.
- Verified with strict TLS (Playwright + Edge): all four pages, all 56 assets, `www` → apex and
  `http` → `https` redirects, no console errors. The Google map renders, so the Maps key already
  accepts bellclair.com. The old staging path now returns 404; it was never public or indexed.
- **Indexing on** 2026-10-15 (`blog_public` 1): pages carry `max-image-preview:large`, and
  `robots.txt` points at `wp-sitemap.xml`, which lists the four pages. `?author=` and `/author/`
  301 home; the logged-out users REST route returns no route.
- **Search Console:** URL-prefix property `https://bellclair.com/`, HTML-tag method. The token is
  in `inc/seo.php` (theme 1.0.5, homepage only). Do not remove it, because Google re-checks.
  John verifies and submits the sitemap.
- SMTP: configured 2026-10-23; see "Mail".
- Backup before the rewrite: `~/premigration/domain-cutover/site3-bellclair-2026-10-15-1815.sql`.

**Sources for content and assets (original 2026-09-30 build).** Before the SharePoint share was
available, everything came from:
- The email's 3 logo PNGs and the brand PDF. The cream/gold on-dark logo and the favicon were
  derived from the black/gold PNG, following the guide's "Color Usage" panel.
- 9 photos from the Sterling portfolio page (`sterlingpropertiesnj.com/sterling-portfolio/bellclair-at-montclair/`)
- Sterling's AppFolio listings (filter `property_list=BELLCLAIRE, LLC`): 13 interior and aerial
  photos, two branded floor-plan sheets (**Dorsey** 2bd/1ba 1,075 sf, **Ellington** 2bd/2ba
  1,125 sf), two Matterport tours (`hrsGWLg4gYT`, `ah1D28hoCbj`), the amenity and feature copy,
  and the pet policy

### Open — Bellclair

**Theme fix, not urgent:**
- **The closing-CTA eyebrows ("Ready to Move In?" and the inner pages' CTAs) render in muted
  ivory with a 40px gap**, not in the accent colour with 16px as on the approved preview
  (checked on bellclair.com, 2026-11-09). In the patterns the eyebrow is a `<p>`, so
  `.cta-section p` outranks `.eyebrow`. Riverbend's fix is two rules in its section 29m
  (`.cta-section p.eyebrow`); port them and bump the version. Rivergate has not been checked.

**Waiting on Nina:**
- **Duplex drawing — built 2026-10-14 (theme 1.0.3).** Nina's screenshots of the plan from a
  listing site were rebuilt onto the blank Duplex template: Unit A, with the garage level,
  first floor and second floor, and labels retyped to match the other sheets. Sources and
  script are in `bellclair-montclair/floorplan-sources/duplex/`. The plan is three levels: a
  private tandem garage (11'8" × 43'8"), storage and a shared entry at ground level, then two
  living floors. **The drawing shows 2.5 baths** (a powder room plus two full baths), but the
  sheet and the site say 2. Confirm with the client. Swap in a clean drawing from the Regional
  Manager if one arrives, keeping the filename `duplex.jpg`.
- **A second "Holloway" sheet** (`Holloway (2).jpg`: 691 Bloomfield, 2bd/2ba, 1,134 sf) is a
  different plan under the same name. Only the 1bd/825 sf loft is on the site. Ask what the
  2-bed plan is called and whether it belongs in the selector.
- Plan names follow the sheets: **Basie** and **Calloway** (not "Bassey"/"Callaway").
- **Licensed webfonts.** Micaroline and ITC Avant Garde Gothic Pro are commercial. The preview
  uses Poiret One and Questrial as stand-ins. To switch, drop in the files and uncomment the
  `@font-face` block at the end of `global.css` (see `assets/fonts/README.txt`).

**Confirmed by the client (2026-10-14), live in theme 1.0.2 and on production pages 6 and 9:**
- **Leasing office hours:** Tuesday–Saturday 10 AM–5 PM, closed Sunday and Monday, **by
  appointment only** (2026-10-15: the leasing manager is not on site full time, so every visit
  is by appointment within those hours). The appointment line sits in bold above the hours. These are in
  the homepage contact section and in the JSON-LD (`openingHoursSpecification`, `inc/seo.php`),
  so change both together.
- **Early lease termination:** the resident stays responsible through the full term, but may end
  the lease early with 60 days' written notice plus a two-month rent penalty, and owes rent
  through the notice period on top of the penalty. Two lines were added to the Residents page's
  Move-Out block, which is now titled "Move-Out & Lease Termination".

**Copy to confirm with the client.** All of these came from AppFolio listing text or were
carried over from Rivergate, and none has been verified with Sterling:
- "Hardwood floors throughout" (AppFolio) was **deliberately left out**. The photos look like
  vinyl plank, and Rivergate's flooring rule shows Sterling cares about this wording. Ask
  before saying anything about floors.
- "Gas ranges" (AppFolio, townhome text) was **left out**. The kitchen photo shows an
  electric coil range.
- The townhome collection at 8 Bell St (private 2-car garages, loft/duplex units, 14 ft
  ceilings) is only described as "select residences". EV charging says only "ChargePoint
  electric-vehicle charging on site". **John, 2026-10-14: treat both as correct unless the
  client says otherwise.** Do not add detail (charger count, fees, unit list) without a source.
- The contact section now lists residences at "7 & 8 Bell Street and 691 Bloomfield Avenue",
  since the Holloway lofts are at 691 Bloomfield.
- Residents page: **quiet hours and the parking rules** are still Rivergate's text, and
  "Maintenance Requests" points at the AppFolio portal (Rivergate uses Pilera). The Regional
  Manager and Bellclair staff are confirming all three (asked 2026-10-14). The after-hours line
  is assumed to be the office number.
- ~~The email address~~ **Confirmed by the client 2026-10-14:** `bellclaire@spgnj.com`, spelled
  with an **e**, is correct.
- The address: the email says "691 Bloomfield Avenue 7 8". The units are **7 and 8 Bell
  Street** and the leasing office is 691 Bloomfield Avenue. Both appear in the contact section.

**Infrastructure:**
- **Google Maps key is referrer-restricted.** It refused `localhost`. Add the Vercel preview
  domain (and later the production domain) to the key's allowed referrers. If Google refuses
  the domain, the preview falls back to an OpenStreetMap embed (`gm_authFailure` in `site.js`),
  so the client never sees an error box.
- **Vercel.** Both previews are in the team "jjosephsen-bruddas' projects"
  (jjosephsen@bruddasindustries.com), as `bellclair-montclair-preview` and
  `rivergate-bordentown-preview`.
  - **How they deploy.** Each project is Git-connected to this repo, with the property folder as
    its Root Directory (the preview links to `../theme/`). `main` is the production branch, so
    every merge rebuilds both, whatever folder changed.
  - **Client links:** `https://bellclair-montclair-preview.vercel.app/` (vercel.json redirects to
    `/preview/`) and `https://rivergate-bordentown-preview.vercel.app/preview-1/`. Rivergate's
    root returns 404, because it has no redirect.
  - **Branch deployments are behind Vercel login** (Deployment Protection), so they are not
    client links.
  - **Theme PHP was exposed.** Until 2026-10-16 both projects served the theme's PHP as plain
    text (e.g. `/theme/bellclair-montclair/functions.php` returned 200). The only sensitive-looking
    value was the Maps key, which is public by design. Each property folder now has a
    `.vercelignore` that keeps everything but `theme/*/assets/` off Vercel.
- The "More Communities" cards are the six the client chose (2026-10-15): Riverbend
  (Florham Park), MillPond (Franklin Lakes), Canterly Place (Livingston), Station Court
  (Berkeley Heights), Columbia Court (Springfield) and Lafayette Court (Morristown). Each links
  to its Sterling Portfolio page, all of which returned 200 that day; the towns come from those
  pages. "MillPond" follows Sterling's own spelling. Station Court's portfolio URL misspells
  "berkely", but the card text spells Berkeley correctly.

**Neighborhood times are measured, not estimated.** They were routed from 7 Bell St (US Census
geocode 40.817948, −74.222495) with OSRM, 2026-09-30: foot routing for anything under 25
minutes on foot, car routing beyond that. Like Rivergate's, re-measure rather than guess if a
place is added or moved. The nearest train station (Walnut Street) is a **22-minute walk**,
and Bay Street, the main Midtown Direct stop, is a 27-minute walk or 4-minute drive. So the
copy never calls the trains "steps away". Church Street (5 min), the Art Museum (5 min) and
Whole Foods (2 min) are the walkable highlights. Route data: OSRM foot and car profiles,
OpenStreetMap geocodes, with each POI's coordinates in the `data-lat`/`data-lng` of its list
item in `index.html`.

---

## Where Riverbend stands

Property #3 of 10: **Riverbend at Florham Park**, 1901 Sterling Drive, Florham Park NJ 07932.
Brief: Nina Chichelo's email "Next Website: Riverbend" (2026-10-20, to John and Chris). Nina
describes it as "small, community-oriented". Sterling is still writing text for the new site, so
the brief carries only the contact facts. Branding and visuals are complete. The meeting is the
following Monday.

**Live at `https://riverbendatflorhampark.com`** since the 2026-11-30 domain cutover (see
"Domain cutover — riverbendatflorhampark.com" below); indexed from the same day; Search Console by HTML file (theme 1.0.3). Production blog 4
(was the staging host's `/riverbend-florhampark/`). The fork (PR #56) and its deploy workflow
(PR #57) are merged. The static preview in
`riverbend-florhampark/preview/` was approved (confirmed by John, 2026-11-09). It is a one-page
homepage plus Residents, Availability and Gallery, as at Bellclair. The Vercel project is
`riverbend-florhampark-preview` (`https://riverbend-florhampark-preview.vercel.app/`). The theme
`riverbend-florhampark` 1.0.0 is forked from Bellclair 1.1.4 and runs in Local as blog 4 too.
The client gave the go-ahead before the cutover. From here on a copy change goes in
the preview, the patterns **and** the production page content (patterns are copy-on-insert), and
production changes go through **edit-site-prod**.

**Live on the staging host (2026-11-10).**
- Search engines are discouraged (`blog_public` 0; pages carry `noindex, nofollow`). The staging
  host's certificate does not cover it, so browsers warn — fine for internal review, not a link
  to send the client.
- Theme 1.0.0 deployed by `deploy-riverbend.yml` and enabled for blog 4 only. Secrets
  `RIVERBEND_THEME_PATH` and `RIVERBEND_SITE_URL` (the staging URL for now). The first run failed
  in rsync because the path secret had been set from Git Bash, which rewrote it to a Windows path
  (OPERATIONS trap 11); re-set from PowerShell. The next run failed only the smoke test (no pages
  yet), and the run after the pages went in was green.
- Theme **1.0.1** (2026-11-13): the old site's URLs 301 to their new homes (`/amenities/`,
  `/floor-plans/`, `/photo-gallery/`, `/portfolio/*`, `/view-availability/`, the four
  `/request-availability-the-<plan>/` pages, `/location/`, `/contact/`, `/thank-you/`, `/about/`,
  `/residents-4-blocks/`). Path-matched and only on a 404, so a real page always wins; the old
  theme's demo pages (samples, features, our-work, blog) are left to 404. Map in
  `functions.php` §10.
- **Copy trim (2026-11-16).** Nina asked for the text to be "modernized and shortened". It was
  judged already short and current, so only 15 lines changed: repeated words ("community …
  community", "complimentary courtesy"), stock phrases ("Photos only tell part of the story",
  "Don't hesitate to reach out") and facts said twice on Availability and Residents. No fact
  changed. Applied to production pages 4–7 (see "Changes made directly in the database"), and
  the same text is in the patterns and the preview. The theme-rendered text (hero, amenity cards,
  plan labels, explorer, forms, titles) was left alone. The shuttle amenity card in
  `_shared.php` still says "complimentary courtesy shuttle"; change it at the next theme release
  if wanted.
- `acf-json/` written in place from `main` (master:www-data, 775/664, as on Bellclair); ACF
  registers both groups (4 amenity fields, 13 floor-plan fields).
- Pages 4–7 (Home, Availability, Gallery, Residents) inserted from their patterns with
  `scripts/prod.sh insert-page`; Home is the front page. Varnish purged.
- QA on production (Playwright + Edge, certificate ignored): page heights identical to local on
  all four pages at 390/900/1440, no console errors, failed requests or sideways scroll, and no
  references to the local host. The Google map renders (the key already allows the Cloudways
  host).
- All four pages open in the editor with no invalid blocks (John checked on production,
  2026-11-30). "Hello world!" and "Sample Page" were trashed at the cutover.
- **Forms:** both are addressed to `riverbend@spgnj.com`. Rob added the FluentSMTP connection
  (2026-11-16, reply to "One more FluentSMTP connection: Riverbend"), saving the sender as
  **`Riverbend@spgnj.com`**, capitalised like Rivergate@ and Bellclaire@. Theme **1.0.2** sets
  `RIVERBEND_MAIL_FROM` to match exactly; under 1.0.0–1.0.1 the lowercase sender matched no
  connection, so mail would have gone out through the default Rivergate one. Submissions are
  saved under Leads either way. Delivery not yet test-submitted on production.

**WordPress fork (theme 1.0.0, 2026-11-09).**
- **Base.** `bellclair-montclair` 1.1.4, copied in around the preview's `assets/` and re-prefixed
  per the naming below. Rivergate had no fixes since 1.17.2 that Bellclair lacks.
- **Dropped from the base:** the film-frame block, the film pattern and band, the film modal
  (footer and `main.js`), the videos, and Bellclair's eight plans (Duplex included).
- **Added:**
  - the shuttle band (`patterns/parts/shuttle.php`) in place of the film band. Its intro and
    stat cards are core blocks; the timetable is a new dynamic block,
    `riverbend/shuttle-schedule`, whose times are edited in the sidebar, one per line
    (`5:22 AM | arrives 5:28`).
  - a photo hero (main entrance), with an optional background video if Nina supplies one.
  - a "Take a 3D Tour" button in the amenities photo panel (Chatham by default, editable).
  - the preview's line icons for every amenity, plus a new `grounds` icon key (ACF choice too).
  - map directions that default to driving, and walk only for places measured as a walk.
- **Data is in the fallbacks**, as at Bellclair: the ten amenities and four plans in
  `blocks/_shared.php`, the 23 neighborhood places in the explorer's `render.php`. The CPTs stay
  empty (OPERATIONS trap 8).
- **CSS beyond the preview's `global.css`:**
  - Bellclair's `.form-hp` honeypot rule (section 22). The preview's stylesheet was copied before
    the lead-capture change, so without it the "Leave this field empty" trap showed on the form.
  - 29d's wave divider now also matches `.wp-block-separator.divider`. Section 28's flat 2px bar
    outranked it, so every divider on the WordPress pages was a plain bar, not the wave.
  - 29m bridges: shuttle-band groups and stat paragraphs, the residences split's top margin (lost
    to core's first-child reset), the contact column's last margin, and the CTA eyebrow's colour
    and spacing (`.cta-section p` outranked `.eyebrow`; see the Bellclair item under Open).
- **Identity:** titles and descriptions, the JSON-LD (address, the clubhouse pin, phone, three
  opening-hours blocks, pets, amenities) and the share image (main entrance). Bellclair's
  `google-site-verification` token is removed; Riverbend gets its own at go-live. Mail is
  `riverbend@spgnj.com` both ways: the contact block's `recipientEmail` in the pattern, the
  inquiry pop-up default and `RIVERBEND_MAIL_FROM`.
- **Local QA (2026-11-09),** `scripts/site-qa.py` at 390/900/1440: the homepage, Availability and
  Gallery are identical in height to the preview; Residents is within 10px (0.2%). No console
  errors or failed requests. All four pages open in the editor with no invalid blocks (353
  blocks). The tour form and the inquiry pop-up each saved a Lead and reached Mailpit from and
  to `riverbend@spgnj.com`.
- **Local site:** blog 4, `http://sterling-network.local/riverbend-florhampark/`. Pages: Home 3
  (front page), Availability 4, Gallery 5, Residents 6. The theme junction points at the main
  checkout (repointed from the `sp-riverbend-wp` worktree on 2026-12-01, when that worktree was
  removed), so Local shows whatever branch the main checkout has out.

**Naming (decided with John, 2026-10-20).**
- Slug: `riverbend-florhampark`.
- For the fork: `riverbend_` / `RIVERBEND_`, CPTs `rb_amenity` / `rb_floor_plan`, ACF groups
  `group_rb_*`, blocks `riverbend/*`, buttons `is-style-riverbend-*` (already renamed in
  `global.css`), and `deploy-riverbend.yml` with `RIVERBEND_THEME_PATH` / `RIVERBEND_SITE_URL`.

**Facts and their sources.**
| Fact | Value | Source |
|---|---|---|
| Name | Riverbend at Florham Park ("Riverbend" one word, as in the logo) | Brand sheet, current site, AppFolio |
| Address | 1901 Sterling Drive, Florham Park, NJ 07932 | Brief |
| Phone / email | 973.665.0050 / `riverbend@spgnj.com` | Brief, floor-plan sheets |
| Office hours | Tue & Wed 10 AM – 5 PM · Thu 10 AM – 6 PM · Fri 10 AM – 5 PM · Sat 9 AM – 5 PM · Sun & Mon closed (Nina wrote "OFF") | Nina, "Re: Riverbend Website - First Preview" (2026-10-22) |
| Plans | Madison 1bd/1ba 725 sf (floor 1) · Livingston 1bd/1ba + study 800 sf (floor 1) · Chatham 2bd/2ba 1,050 sf (floor 2) · Florham 2bd/2ba 1,225 sf (floor 2). All in Buildings 1–18; every sheet shows a balcony, walk-in closet, washer/dryer and garage | "Updated Floorplans" sheets (SharePoint) |
| 3D tours | Madison `qRBhDU6A7ZQ`, Livingston `yGQSWLhuVAq`, Chatham `bbuj3Fchx1H` (Matterport's own titles name each plan). Florham has none | AppFolio listings |
| Pets | 2 pets max. Dog: $500 non-refundable deposit + $50/month. Cat: $250 non-refundable deposit + $25/month. The old "small dogs" (AppFolio) and "select buildings" (current site) limits were dropped by John's decision, because Nina's policy doesn't state them | Nina (2026-10-22) |
| Shuttle | Weekday AM/PM route. Riverbend is Stop #3, in front of the Gate House; Stops #1–2 are Sun Valley Buildings 16 and 13 and are not on the site. Mornings leave Riverbend at 5:22, 5:42, 6:07, 6:17, 6:32, 6:47, 7:02, 7:21, 7:37, 7:54, 8:15 and 8:27 AM, each reaching Chatham station 6 minutes later. Evenings leave Chatham station every 15 minutes, 5:30–8:30 PM; the sheet gives no Riverbend arrival times | "Shutte Service Schedule.pdf", attached to Nina's follow-up email (2026-10-22) |
| More Communities | Canterly Place, Lafayette Court, Willow Court | Nina (2026-10-22) |
| Resident portal | AppFolio (`sterlingproperties.appfolio.com/connect`), for rent and service requests | Current site's Residents page |
| Apply / availability | AppFolio city filter `filters[cities][]=Florham Park`, which returns exactly Riverbend's four listings (2026-10-20). Riverbend has no `property_list` value of its own, unlike Bellclair's `BELLCLAIRE, LLC` | AppFolio |
| Amenities | clubhouse, fitness center, pool and patio, BBQ, private entrances, garages with remote openers, weekday morning-and-evening shuttle to Chatham station, landscaped grounds with snow removal, onsite and 24/7 emergency maintenance, individual storage | Current site's Amenities page, Sterling portfolio page |
| More amenities | EV charging, quartz countertops, gas heat, central air, private garage with direct entry into the home | AppFolio listing amenities |
| Domain | `riverbendatflorhampark.com`, in Sterling's GoDaddy account | Brief |
| Utilities | **Residents pay water and sewer.** Never list them (or any utility) as included. The old portfolio listing's "Utilities included: Garbage, Water, Sewer" is wrong; the preview never carried it (checked 2026-11-05). Garbage is unconfirmed either way | Riverbend office via Nina, "Fw: Riverbend website" (2026-10-30) |

**Brand.**
- Source: `Riverbend_Brand_1-Pager.pdf` (New World Group). The sheet covers a family of
  Riverbend properties: Wappinger Falls, East and Florham Park. Florham Park's colourway is the
  coral sub-line.
- Palette in `:root`: charcoal `#232121`, coral `#EB6F63`, sage `#A8C1AA`, sky `#A0BEE2`,
  cream `#F5F1E9`. The scheme is the same light field with dark bands as Bellclair: a cream page,
  charcoal bands, and a pale-sage `.section--alt`.
- Coral fails as small text (2.7:1 on cream), so eyebrows and links use `--color-primary`
  `#A63F35` (5.5:1 cream, 5.0:1 sage band). Coral itself is only a fill with charcoal labels
  (5.3:1), a rule or an icon.
- Typefaces: Condor Light, Acme Gothic Extrawide and Area Normal, all commercial. Stand-ins are
  Jost, Syncopate and Manrope, with the `@font-face` block commented out (see
  `assets/fonts/README.txt`). Acme Gothic, as Syncopate, is a third token (`--font-accent`) for
  eyebrows and labels.
- The brand's wave pattern is a 64×12 CSS tile (`.wave-texture`) on the dark bands, and the
  wave line is the `.divider`.
- Logos are the guide's SVGs: the secondary wordmark in the header (charcoal / cream) and the
  stacked primary logo in the footer. Site icons are the coral R mark on cream, opaque.
- Riverbend-only CSS is in section 29. Bellclair's film band, film modal and gold deco rules are
  gone. A new `.shuttle-band` is registered in both dark-band lists in section 4.

**Photos (2026 shoot, SharePoint `07_Assets/River Bend (Florham Park, NJ)/Photos`).**
- Only the "Updated" folders are used, never "Old".
- **Residences:** every residence photo is from the four model units (Madison 1205, Livingston
  1401, Chatham 510, Florham 1802), all with the same finish: white cabinetry, white counters,
  stainless appliances and tile kitchen floors. The Virtual Staging sets are captioned
  "Virtually Staged".
- **Clubhouse:** the clubhouse photos are the 1200px MLS exports. The High Resolution files are
  online-only, and their paths exceed Windows' 260-character limit, so OneDrive refuses to
  download them ("The cloud operation is invalid"). Swap in the high-res versions if they are
  ever needed, for example by shortening the folder path.
- **Other rooms:** the clubhouse restrooms are not used.
- **October 2026 exterior shoot** (Nina, "New Riverbend Photos", 2026-10-30; SharePoint
  `SPGProperties` › "Oct 2026 Property Exterior", High Resolution and MLS sets of 15 photos). Nina
  sent it to replace **the drone photos and the photos with the old signage** (the blue
  "riverbend at florham park" sign and banners). Applied 2026-11-05 from the MLS exports
  (2700–2800px):
  - **All four drone aerials are removed** (`images/aerials/` is gone), as is the aerial social
    share image, now cut from photo 10. Don't bring aerials back without asking Nina.
  - **Old-signage shots replaced in place:** `main-entrance` (photo 10, now also the homepage
    hero), `entrance-sign` (16, gallery hero), `entry-drive` (7, availability hero),
    `monument-sign` (1), `clubhouse/clubhouse-exterior` (25) and `garden-benches` (28).
  - **New files:** `entrance-approach` (4), `entrance-corner` (13), `rental-office-sign` (19),
    `community-drive` (22, the neighborhood photo) and `clubhouse/ev-charger` (31, the EV
    Charging amenity photo).
  - **Not used:** the four lamp-post banner close-ups (34–37). `residences-garages` (summer
    2026) stays; its only sign is a small building-number plaque.
  - The pool gallery lost its aerial, so its six photos now alternate wide and single to fill
    the three-column grid.

**Neighborhood times are measured, not estimated.** They were routed with OSRM on 2026-10-20,
using foot routing under 25 minutes on foot and car routing beyond that.
- **Origin.** The routes start at the unnumbered building beside the pool (OpenStreetMap way
  1368465163, 40.75336, −74.36954), taken to be the clubhouse; "1901 Sterling Dr" is not in OSM,
  and the Census geocoder does not match it. Re-measure rather than guess if a place is added.
- **Location.** Riverbend is on North Passaic Avenue at the Chatham line, beside the Passaic
  River, not up on Columbia Turnpike. Chatham station is a **4-minute drive** and the only rail
  nearby; Florham Park has no station.
- **Drive times are free-flow**, with no traffic, and the section intro says so. Downtown Chatham
  is a 24.6-minute walk, shown as its 3-minute drive.
- **Corrected from the old site's location claims:**
  - "Three minutes from Chatham Train Station" is 4 minutes by car.
  - "Elm Street Recreational Complex" does not exist; the nearest match is the borough fields
    off Elm Street.
  - "Center Court Tennis Club" is Centercourt Athletic Club of Chatham, next door. It is listed
    mainly for pickleball, so the card says "racquet club".
  - "St. Barnabas" is now Cooperman Barnabas Medical Center.
- **Residents page numbers:**
  - Florham Park Police dispatch 973-377-2206 (Morris County OEM and NJ 211; the borough's own
    police page labels no non-emergency line).
  - Electric is JCP&L: outages 1-888-544-4877, from the FirstEnergy NJ bill insert of Nov 2025.
  - Gas is PSE&G: leaks 1-800-880-7734, with Florham Park listed in PSE&G's gas tariff.
- **Working files:** the full route table and rejected places are in the session scratchpad
  (not in the repo). The coordinates are in each list item's `data-lat` / `data-lng`.

### Open — Riverbend

**Copy to confirm with the client.** None of these is verified with Sterling:
- **55+ / age restriction.** The current site markets Riverbend as "NJ's newest 55+ Apartment
  Community" and "Adult Lifestyle Living". The brief, the portfolio page and the AppFolio listings
  never say so, and AppFolio lists a playground (the old site lists a tot lot). The preview makes
  **no age claim**, by John's decision on 2026-10-20, because an age restriction has fair-housing
  weight. Ask Nina whether it is still age-restricted. That answer also decides whether the
  playground belongs on the site, so it is left out for now.
- **Flooring is not described.** AppFolio and the portfolio page say "hardwood floors", and the
  old site says "hardwood and ceramic tile flooring with partial carpeting in select homes".
  Rivergate's flooring rule shows how much Sterling cares about this wording, so ask before
  saying anything.
- **Hours.** Confirmed by Nina (2026-10-22). Whether visits are by appointment is still unknown.
- **Shuttle.** The schedule is confirmed (2026-10-22) and is on the homepage as a timetable.
  "Complimentary" still comes only from the old homepage. The PDF's tables run to the bottom
  edge of its single page; if a second page has later runs, add them.
- **9-foot ceilings** (Residence Features list) has no recorded source: it is not on the floor-plan
  sheets or in the facts table above. Confirm it with Nina.
- **Pets.** The fees and the two-pet limit are confirmed (2026-10-22). Ask whether there are
  size, weight or breed limits, or buildings without pets, since the old sources said "small
  dogs" and "select buildings".
- **EV charging** is from AppFolio (the clubhouse photo shows a charging space). Do not add a
  count or fees.
- **Clubhouse.** "Renovated" comes from the SharePoint folder name ("Updated Renovated
  Clubhouse"). "Fireside lounge", "coffee bar" and "pergola" describe what the photos show.
- **Not used on the preview:** the old site's "200 private apartments" (unit count), its "1 Month
  Free" promotion, the 2016 brochure, and the rental-application PDF, which now returns 404 (the
  preview uses AppFolio).
- **Residents page.** The guideline blocks carry only sourced lines. Quiet hours, parking rules,
  packages and move-out terms are omitted until the client supplies them, unlike Bellclair, which
  carried Rivergate's text. Police and utility numbers were looked up (sources below).
- **Sister communities.** These are Nina's three (2026-10-22). Canterly Place (Livingston) and
  Lafayette Court (Morristown) link to their Sterling Portfolio pages. **Willow Court** is not
  in the portfolio (all 30 entries checked 2026-10-22), on AppFolio, on SharePoint or in a web
  search, so its card shows the name only, with no town and no link. Ask Nina for both. The
  portfolio returns 403 to a bare `curl` but 200 with a browser user agent.
- **Spelling.** The SharePoint folder and the AppFolio description spell it "River Bend"; the
  brand and the logo say "Riverbend".

**Waiting on Nina:** the text for the new site (in progress, per the brief); the web licences
for the three fonts; a Florham Matterport tour; any video (the SharePoint `Videos` folder is
empty); Willow Court's town and link. The October 2026 exterior shoot has arrived (above);
any further shoots (pool in season, interiors) would be new.

**Infrastructure:** the Maps key's allowed referrers now include
`riverbend-florhampark-preview.vercel.app` and `riverbendatflorhampark.com` (John, 2026-11-30).

**Domain cutover — riverbendatflorhampark.com (2026-11-30).**
- **Before:** the domain served the old 2016 WordPress site (GoDaddy hosting, `68.178.221.10`)
  through a Sucuri firewall (`192.124.249.30`), sold by GoDaddy as **Website Security**. GoDaddy
  locks the A record that product creates, so it could not be deleted in DNS until the firewall
  was deactivated under My Products → Website Security. Deactivating it put the origin's A record
  (`68.178.221.10`) back on `@`, which had to be deleted too. **Cancel the Website Security
  subscription** if it is still billing.
- **DNS (GoDaddy, `ns05/ns06.domaincontrol.com`):** `@` A → `142.93.71.107` only; `www` was
  already a CNAME → `@`. **Kept:** `mail` A → `68.178.221.10`, MX → `mail.riverbendatflorhampark.com`
  and the SPF TXT (separate GoDaddy mail hosting).
- **Site URL:** `wp_blogs` row 4 set to `riverbendatflorhampark.com` `/` over WP-CLI, not in
  Network Admin; `home`/`siteurl` changed by the rewrite below.
- **Page content:** 11 staging URLs rewritten with `wp search-replace
  'https://wordpress-1661870-6622382.cloudwaysapps.com/riverbend-florhampark'
  'https://riverbendatflorhampark.com' --skip-columns=guid --precise` (2 options, 9 in page
  content). The JSON-escaped form had 0 matches; the only staging references left are in the
  trashed "Hello world!" and its revision. Varnish purged for all three hostnames.
- **Rewrite rules had to be flushed** (`wp rewrite flush`). They were generated while the site
  lived in a subdirectory, and WordPress only adds the `robots.txt` rule for a site at `/`, so
  `robots.txt` returned the theme's 404 page until the flush. Bellclair did not hit this.
- **Cloudways:** `riverbendatflorhampark.com` and `www` added under Domain Management (until then
  the server answered 403). The Let's Encrypt certificate was reissued with **all six names**:
  rivergatenj.com, bellclair.com and riverbendatflorhampark.com, each with `www`. All six pass
  strict TLS.
- `RIVERBEND_SITE_URL` set to `https://riverbendatflorhampark.com`; a manual workflow run after
  the cutover was green.
- **Verified:** `scripts/site-qa.py` on all four pages at 390/900/1440 (no console errors,
  failed requests or sideways scroll; theme 1.0.2 served). `www` → apex and `http` → `https`
  redirect. The 1.0.1 old-site redirects land correctly (`/amenities/`, `/floor-plans/`,
  `/photo-gallery/`, `/view-availability/`, `/location/`, `/contact/`, `/about/`,
  `/request-availability-the-*/`, `/portfolio/*`).
- **Indexing on** (`blog_public` 1): pages carry `max-image-preview:large`; `robots.txt` points at
  `wp-sitemap.xml`, which lists the four pages.
- **Mail:** a `wp_mail` test from blog 4 went out as `Riverbend Website <Riverbend@spgnj.com>` and
  FluentSMTP logged it `sent` (`wp_4_fsmpt_email_logs`). No live form was test-submitted.
- `scripts/maintenance/sites.txt` lists the site.
- **Search Console:** URL-prefix property `https://riverbendatflorhampark.com/`, **HTML-file**
  method (`googleb4eb6cd14a4f9d84.html`), unlike the HTML tag on Rivergate and Bellclair. Theme
  **1.0.3** serves the file from `inc/seo.php` on `parse_request`, so it needs nothing in the
  network-shared web root and appears on no other property's domain. Never remove it: Google
  re-checks. Varnish caches 404s, so the file's URL needed a purge after the deploy.
  **Verified and `wp-sitemap.xml` submitted (John, 2026-12-01).**
- Backup before the rewrite:
  `~/premigration/domain-cutover/wordpress-1661870-6622382-cloudwaysapps-com-riverbend-florhampark-20261130-190041.sql`.

**Billing (Odoo):** launch invoice BI-INV-0016, $1,020 = build and launch $1,000 + December 2026
hosting $20 (posted 2026-12-01). No prorated charge for the launch day, as at Bellclair, whose
partial October was not billed. Hosting from January is SUB-0003 ($20/month, invoiced on the 28th
for the next month alongside SUB-0001/0002; posts automatically, never emails).

**Still to do after launch:** cancel the GoDaddy Website Security subscription.

---

## Where The Arden stands

Property #4 of 10: **The Arden**, 100 Spangenburg Lane, Franklin Township (Somerset County), NJ
08873. The working name was "Sterling Pointe", and the brand guide's lockup "The Arden at Sterling
Pointe" is **retired**: Nina (2026-11-16) says it is "just called The Arden" from now on. Brief: Nina Chichelo's emails "The Arden (Sterling Pointe) -
Next Website" (2026-11-11, to John and Chris) and her reply the same day: **a splash page first,
then the official website closer to the end of December.** She describes a splash page as "one
page of a website with general information and more of a COMING SOON vibe. 'Inquire here for
more information' etc.", and points to Blue Hill's (`bluehillnj.com`) as the example.

**Stage: splash live at `https://theardennj.com` since the 2026-12-09 domain cutover (see "Domain cutover — theardennj.com" below).** Indexed; Search Console verified by HTML tag (theme 1.0.1, 2026-12-09); leasing phone (732) 917-4956 on the page and in the JSON-LD (theme 1.0.2), the thank-you email and the form's error message (theme 1.0.3), 2026-12-14; mail sends through The Arden's own FluentSMTP connection, proved end to end 2026-12-09 after the evening's "Mail outage" (below). The client approved
the round-4 design, and John decided the splash launches on the multisite as a one-page Arden site
(it does not stay static). The domain went live before Rob's SMTP connection, as planned. The full
site follows later, built from the other properties' templates. See **"The WordPress splash"** below.

**The static preview** (round 4 of revisions, 2026-11-24): the page
is `arden-franklin/preview/index.html` (built 2026-11-13, PR #60). It is a single page; there are
no Residents, Availability or Gallery pages yet. `theme/arden-franklin/` holds only `assets/`
(`global.css`, logos, site icons, the share image, the contour-line texture, the email header and the fonts README) at the time; the WordPress theme now sits around those assets.
The client link is `https://arden-franklin-preview.vercel.app/` (Vercel project
`arden-franklin-preview`, Root Directory `arden-franklin/`), sent to Nina 2026-11-14. Her first
reaction: "we love the modern background design and neutral colors."

**Round 1 (Nina, 2026-11-16, three emails in the same thread, after a call with the team):**
- Address 100 Spangenburg Lane, Franklin Township NJ 08873, and email `thearden@spgnj.com` added to
  the interest section. **No phone number yet.**
- "At Sterling Pointe" removed everywhere (the hero line under the logo, the title and share
  tags, the location fact, the footer) and from the share image.
- **Background pattern:** she asked for something closer to a screenshot of Kelly Wearstler's
  *Graffito* wallpaper (bold cream hand-drawn angular lines on black). That is a commercial,
  copyrighted design, so the new texture is an **original** generated pattern in the same spirit
  (`assets/images/texture/lines.svg`: non-touching angular meanders and hairpins with a wobbly
  brush, Stone on Espresso), not a trace of it. It replaces the contour lines on the hero, the
  values band and the setting panel, and the share image. The hero has an espresso pool behind
  the logo so it stays legible at the higher opacity.
- Domain bought: `theardennj.com` (pointed at the Cloudways server 2026-12-09).

**Round 2 (John, 2026-11-16):**
- **The Arden is a 55+ community** (confirmed by John). The page says so in the line under the
  hero logo ("A 55+ Community", where "At Sterling Pointe" was), the intro ("a new 55+ community
  … a place for adults 55 and over to enjoy life's next chapter"), the "A 55+ Community By
  Sterling Properties" fact, the title, description and share tags, and the share image.
- The Intrigue "Franklin Township / Somerset County, New Jersey" panel with the mark in the
  setting section is gone. The section is now two columns like the intro: heading and copy on
  the left, the three places on the right.

**Round 3 (Nina, 2026-11-23, PR for `feature/arden-splash-round3`):**
- Every "55+ community" is now **"active adult rental community"**: the hero line under the logo,
  the intro, the interest-section fact ("An Active Adult Rental Community Presented By / Sterling
  Properties"), the title, description and share tags, and the share image (rebuilt). The intro's
  "a place for adults 55 and over" is gone too (John, 2026-11-23): the page makes no age claim.
- About: "presented by Sterling Properties" (was "from"); the paragraph about the name (Six Mile
  Run, Colonial Park) is gone.
- The Calm / Comfortable / Contemporary band is replaced by two half-width lists on the same dark
  band (`#features`, `.splash-features`): **Amenity Highlights** — Fitness Center, Community
  Garden, Courtyard / Pergola, Dog Park, Community Clubroom, Pet Friendly, Private Road — and
  **Unit Features** — Balconies, Quartz Countertops, Stainless Steel Appliances, In-Unit Laundry,
  Private, Covered Garage Parking Available, Storage Rooms Available. Both lists are Nina's; the
  eyebrows ("The Community", "The Residences") are ours.
- The paragraph under "Join the interest list." is gone.
- Footer: a **no-smoking** badge (`badges/no-smoking.svg`, drawn to match the other two) and a
  white heart in place of the red ❤️ in the Brudda's credit.
- She also asked for screenshots of each background pattern to compare: the round-1 contour lines
  and the current line pattern, both on today's hero, were sent separately (not in the repo).
- **Not done here:** the form. Nina wants every submission collected and an auto-responder email;
  John is emailing Rob about the SMTP connection for `thearden@spgnj.com`, and offering a pre-built
  HTML auto-responder template.
- **Auto-responder sample** (for Nina's review, 2026-11-23): `preview/email/inquiry-thank-you.html`,
  served at `https://arden-franklin-preview.vercel.app/preview/email/inquiry-thank-you.html` once
  merged. A table-based 600px email in the splash's palette and type (Georgia/Arial fallbacks where
  the client blocks web fonts): the header pattern (`assets/images/email/header-pattern.jpg`, a
  1200×560 render of the texture, re-rendered on `contours.svg` in round 4; Outlook shows plain espresso), a thank-you, an echo of the
  submitted fields (sample data), Nina's amenity and unit-feature lists, contact details and an
  "Email The Arden" button. Images use absolute preview-host URLs; repoint them to the live theme
  when it is wired into the WordPress lead form. Expect revisions.

**Round 4 (Nina, 2026-11-24): the contour lines are back.** "The team prefers the original
background graphic with the swirls." Round 1's hand-drawn line pattern (`lines.svg`) is deleted
(it is in git history at `e6ee2a6`) and `assets/images/texture/contours.svg` is restored from the
first build (`12d6bcf`) with its original settings: opacity 0.2 on the hero, 0.09 on the features
band, and **no** espresso pool behind the hero logo. The class is still `.splash-pattern`. The share
image and the email header were re-rendered on the contours. **Don't swap the pattern again without
Nina asking.**

**Community wording (client-verified constraint, Nina 2026-11-23; replaces John's 2026-11-16 "55+
community" rule).** Call it an **"active adult rental community"**. **Never "senior", "elderly" or
"retirement"**, which read the wrong way. Make no claim about age verification, occupancy rules or
HOPA status unless Sterling supplies the wording.

**Naming (decided with John, 2026-11-13).**
- Slug: `arden-franklin`.
- For the fork: `arden_` / `ARDEN_`, CPTs `ar_amenity` / `ar_floor_plan`, ACF groups `group_ar_*`,
  blocks `arden/*`, buttons `is-style-arden-*` (already renamed in `global.css`), and
  `deploy-arden.yml` with `ARDEN_THEME_PATH` / `ARDEN_SITE_URL`.

**Facts and their sources.**
| Fact | Value | Source |
|---|---|---|
| Name | **The Arden** — never "at Sterling Pointe" (dropped by Sterling, 2026-11-16; the guide's identity page and business-card mock-up still show it) | Brief; Nina, 2026-11-16 |
| Address | 100 Spangenburg Lane, Franklin Township, NJ 08873 | Nina, 2026-11-16 |
| Email | `thearden@spgnj.com` | Nina, 2026-11-16 |
| Phone | (732) 917-4956 (`tel:+17329174956`; JSON-LD `+1-732-917-4956`) | Nina, 2026-12-14 |
| Town | Franklin Township, NJ (Somerset County) | Branding proposal cover ("Sterling Pointe, Franklin Township") |
| Domain | `theardennj.com`, bought by Sterling 2026-11-16 (GoDaddy DNS); live 2026-12-09 | Branding proposal, page 2; Nina, 2026-11-16 |
| Brand story | "Arden evokes a sense of natural beauty and timeless sophistication… from the wooded trails of Six Mile Run to the gardens and open green spaces of Colonial Park"; vibe board: "Calm, Comfortable, & Contemporary" | Branding proposal, pages 2–3 |
| Palette | Espresso `#4B3D32`, Walnut `#675A49`, Sage Mountain `#999381`, Intrigue `#818981`, Stone `#CCC9C0`, plus white and black | Branding proposal, page 4 |
| Typefaces | Ansam (headlines, tagline), Mont (headlines, sub-heads, body), Josefin Sans (sub-heads, body). The font packet also shows Craw Modern, with no stated use | Branding proposal, pages 4–5 |
| Logos | **Wordmark: vector** (Nina, 2026-12-21; SVG/AI/EPS/PDF in espresso, black and white). No Stone version was supplied, so the site's Stone SVG is the same file with the brand Stone fill. The standalone **"ar" mark is still PNG only**: it is a different drawing from the "ar" in the wordmark, and no vector was supplied | SharePoint `07_Assets/The Arden/Vector Logos`; the mark in `Branding & Logos/LOGOS/PNG` |

**Brand and build.**
- `global.css` is Riverbend's, re-skinned by the same kind of scripted exact-match transform
  (Riverbend's charcoal/coral/cream → espresso/Intrigue/stone-white). It keeps the light field
  with dark bands; the splash hero is registered in both dark-band lists in section 4.
- **Contrast.** Intrigue and Sage Mountain fail as small text on the light field (3.2:1 and
  2.7:1), so eyebrows and links use `--color-primary #596159`, a deepened Intrigue (5.7:1).
  Muted text is Walnut (6.0:1). The brand tones are rules, icons and large fills only.
- **Buttons** read new `--btn-*` tokens: espresso with a stone-white label on the field, stone
  with an espresso label on dark bands (the tokens flip in the section 4 dark-band rule).
- **Fonts.** Josefin Sans is a Google Font, so the labels are already on-brand. Ansam and Mont
  are commercial: Cormorant and Montserrat stand in, with the `@font-face` block commented out
  (see `assets/fonts/README.txt`).
- **No photography or renderings exist yet**, so the hero is the logo in Stone on Espresso (the
  guide's colour logo panel) over the contour-line texture (`assets/images/texture/contours.svg`;
  see round 4). None of the vibe-board photos is used; they are mood imagery of
  unknown licence.
- Arden-only CSS is in section 29: 29a–29m are the brand layer (most carried from Riverbend),
  29n onward the splash components (`.splash-*`, including `.splash-pattern`). Riverbend's wave divider, wave
  texture and shuttle band are gone.
- `preview/site.js` is cut down to the header, smooth scrolling, scroll reveal and the form. The
  form shows a thank-you state and sends nothing; on WordPress it is the `arden/interest-form`
  lead form (below). There is no inquiry pop-up: the whole page is the inquiry.
- Site icons are the espresso "ar" mark on Stone, opaque (32–512px); the 1200×630 share image is
  the hero (logo, "Coming Soon", "An Active Adult Rental Community · Franklin Township, NJ") on the
  contour lines, rendered from HTML with Playwright (round 4).

### The WordPress splash (theme 1.0.0, 2026-12-05)

`arden-franklin/theme/arden-franklin/`, forked from **Riverbend 1.0.3** rather than Bellclair:
Riverbend is Bellclair 1.1.4 plus the per-property send-as address, and Arden's `global.css`
already came from Riverbend's. Cut down to the one page. **Dropped** (bring them back from
Riverbend for the December site): all nine of Riverbend's blocks, the overlay nav and nav walker,
menus, the amenity / floor-plan CPTs and ACF JSON, the inquiry pop-up, the Matterport and
floor-plan lightboxes, the full-width template, the legacy-URL redirects (theardennj.com has no
old site), Riverbend's Search Console file, and every Riverbend pattern but the Sterling banner.

- **Page:** pattern `arden-franklin/page-coming-soon` = `arden/splash-hero` (dynamic: the
  decorative layers and fixed logo; its lines and buttons are sidebar fields) + intro, features,
  setting and interest-list patterns (core blocks on the 29n classes) + `arden/splash-places`
  (dynamic: the three places with their fixed line icons) + `arden/interest-form` (dynamic) +
  the Sterling banner. Every section is move/remove-locked. The features band's contour texture is
  a `::before` (`.has-splash-pattern`) rather than an empty block. New bridges: `global.css` 29o.
- **Form → Leads:** every submission is saved as a private `ar_lead` (Leads in wp-admin) before
  it is emailed to `ARDEN_LEADS_TO` (`thearden@spgnj.com`; the block's sidebar can override it).
  The honeypot and 3-second timing checks send bots to the Trash, unemailed, and show them success.
- **Auto-responder** (`inc/autoresponder.php`, template `inc/emails/inquiry-thank-you.php`, built
  by script from the approved sample so the markup is identical): the visitor gets the HTML
  thank-you plus a plain-text part, Reply-To The Arden. Sent only when the team email went
  through, so nobody sees an error and a thank-you for the same submission. Images load from the
  live theme folder at send time, so nothing needs repointing at the cutover. The result shows in
  each lead's Submission box. Off switch: the `arden_autoresponder_enabled` filter.
- **`ARDEN_MAIL_FROM` is `thearden@spgnj.com`,** lower case, and Rob saved The Arden's FluentSMTP
  connection ("The Arden Website Lead", checked 2026-12-09) with exactly that sender, so no change
  was needed (unlike the other three, which he capitalised). If he ever re-saves it with capitals,
  change the constant to match. **Test inquiry passed (2026-12-09 22:05 ET):** `arden_submit_lead()`
  run by `wp eval` with John's address as both recipient and visitor (network BCC suppressed); the
  team email and the HTML thank-you both reached his inbox within seconds, not in Junk, from
  "The Arden Website Lead"; the test lead was then deleted. Nothing went to Sterling's inbox.
- **Mail outage (2026-12-09, fixed the same evening).** The relay (`outbound.mailhop.org`) rejects The Arden's
  connection: `535 5.7.8 Authentication rejected`. All four connections use the same username;
  a login-only check (no mail sent) passed for Bellclair, Rivergate and Riverbend and failed for The
  Arden, whose saved password was a different length: Rob's entry was mistyped. Rob re-entered it
  (it was not copied from another connection, because only he knew whether The Arden was meant to
  have its own relay login; it turned out to be the same one). His re-save also changed the
  connection's **Encryption to TLS on port 465**, which hangs: 465 needs SSL from the first byte, so
  PHPMailer waited for a greeting the relay never sent and failed after 300 s with "Could not
  connect to SMTP host" (two test sends). John set it back to **SSL**; the connection then logged
  in in 0.7 s and the test inquiry passed. While it was broken every submission was saved under
  Leads but emailed to nobody, and the visitor saw the form's error message. The one real inquiry
  in that window, **lead 8 (Nina, 2026-12-09 16:32)**, was never emailed: forward it by hand.
- **SEO:** the preview's approved title, description and share copy, and JSON-LD with the address,
  email, phone (from 1.0.2) and Nina's amenity/unit lists. No hours or geo (neither confirmed). Search Console:
  URL-prefix property `https://theardennj.com/`, HTML-tag method, verified 2026-12-09 (theme 1.0.1,
  #76; front page only); `wp-sitemap.xml` submitted. Never remove the tag.
- **Local:** blog 5, `http://sterling-network.local/arden-franklin/`, front page = page 3 "Home"
  (Block Canvas). Timezone America/New_York.
- **QA (2026-12-05):** page heights match the preview **exactly** at 390, 900 and 1440px (every
  section measured, reveal forced on); no console errors, failed requests or sideways scroll. The
  editor opens with 68 blocks, 0 invalid. A real browser submission saved the lead, showed the
  thank-you with focus on it, and delivered both emails to Mailpit (team email Reply-To the
  visitor; auto-reply with the first name, all five fields and theme-hosted images). A sub-3-second
  submission went to the Trash with no email. Known difference: the Sterling banner's ghost button
  is 15px wider than the preview's (the shared button bridge; same height).
- **Staged on Cloudways (2026-12-06).** Site **5** at `https://wordpress-1661870-6622382.cloudwaysapps.com/arden-franklin/` (staging
  host, `blog_public` 0, timezone America/New_York, starter post and page deleted). Theme 1.0.0
  deployed by `deploy-arden.yml` (#72) and enabled for blog 5 only. Page **5** "Home" inserted from
  `arden-franklin/page-coming-soon` as the front page (Block Canvas). Secrets `ARDEN_THEME_PATH`
  and `ARDEN_SITE_URL` (the staging URL until the cutover). Network backup taken first:
  `~/premigration/arden-franklin-setup/network-before-arden-franklin-2026-12-06-1638.sql`.
- **Staging QA:** every section and the full page are pixel-identical to Local at 390 and 1440px
  (4,934 / 6,103 px tall), with no console errors or failed requests; the deploy smoke test is
  green. `site-qa.py` cannot open the staging host (certificate name mismatch), so the check ran
  with certificate errors ignored. The lead path was proved on the server with **all mail
  short-circuited** (a real submission would have emailed Sterling's inbox through the default
  Rivergate connection): the lead saved, the team email and HTML thank-you were routed correctly,
  From was `thearden@spgnj.com`; the test lead was then deleted, so Leads starts empty. Team lead
  emails also BCC John while the network's `sterling_lead_bcc` option is set.
- **Editor check passed (John, 2026-12-06):** page 5 opens in the block editor with 0 invalid blocks.
- **Sent 2026-12-06 (John):** to Nina, the launch plan and an **amended SOW that includes The
  Arden**; to Rob, the request for a FluentSMTP connection for `thearden@spgnj.com`.
- **Go-live plan: Monday 2026-12-07,** or as soon as Rob has SMTP configured, with the DNS switch
  the same day. If SMTP is not ready, launch anyway: every inquiry is still saved under Leads, and
  mail goes out through the default (Rivergate) FluentSMTP connection, so the team notification
  still reaches `thearden@spgnj.com`, but under Rivergate's sender name, as does the visitor's
  thank-you, until The Arden's own connection exists.
- **Domain cutover — theardennj.com (2026-12-09, about 11:30–11:50 ET).** Launched before Rob's
  SMTP connection, as planned.
  - **DNS** (GoDaddy, `ns15/16.domaincontrol.com`; John): `@` A → `142.93.71.107` added; `www` was
    already a CNAME to `@`. GoDaddy's parking was a separate A record shown as "Parked" (it served
    `3.33.130.190` and `15.197.148.33`, a `/lander` redirect) and had to be deleted as well; with it
    still there, two visitors in three got the parking page. No MX records (mail is on `spgnj.com`).
  - **WordPress** (WP-CLI): backups first, in `~/premigration/arden-domain-cutover/` (site 5's tables,
    and `wp_blogs`/`wp_site`/`wp_sitemeta`). `update_blog_details(5)` → `theardennj.com` `/`;
    `search-replace 'https://wordpress-1661870-6622382.cloudwaysapps.com/arden-franklin' 'https://theardennj.com' --skip-columns=guid`
    made **3** replacements (`home`, `siteurl`, and the intro mark's image in page 5; JSON-escaped
    form 0). Rewrite rules flushed; object cache flushed (network-wide); `blog_public` 1.
  - **Cloudways** (Claude, through John's Chrome session): Domain Management adds `theardennj.com`
    and `www.theardennj.com` (no Cloudflare); the Let's Encrypt cert reissued with **8 names**
    (the 6 existing plus both Arden names), new expiry 2027-03-09. Until the domain was added there,
    the server answered 403 for it.
  - **Verified:** all four property homepages 200 with strict TLS; `http://` and `www` 301 to
    `https://theardennj.com/`; canonical `https://theardennj.com/`; no `cloudwaysapps` in the page;
    `robots.txt` lists the sitemap, which lists `/`. `ARDEN_SITE_URL` → `https://theardennj.com`, and
    a manual `deploy-arden.yml` run went green with strict TLS. `site-qa.py`: 6,103 / 5,921 / 4,934 px
    at 390 / 900 / 1440, identical to staging. Added to `scripts/maintenance/sites.txt`.
  - **Afterwards, the same day:** Rob's FluentSMTP connection was already in place, with the
    sender matching `ARDEN_MAIL_FROM` exactly, but with a mistyped password (see "Mail outage"
  above; fixed that evening). Search Console property created and verified through
    John's Chrome session, the tag shipped as theme 1.0.1 (#76), and the sitemap submitted (it showed
    "Couldn't fetch" at first, the usual state right after a submission; it serves 200 to
    Googlebot). No Maps key to update (the splash has no map). The test inquiry
    passed that evening, after the "Mail outage" fix.
- **Leasing phone (theme 1.0.2, 2026-12-14, PR #79).** Nina confirmed **(732) 917-4956**. A Phone
  fact (linked `tel:+17329174956`) sits between Address and Email in the interest section of the
  preview, the `interest.php` pattern part and live page 5 (database edit, below), and the JSON-LD
  has `telephone`. Live and Vercel verified after a purge; `site-qa.py` heights 6,180 / 6,004 /
  4,934 px, identical to the preview.
- **Phone in the email and the form error (theme 1.0.3, 2026-12-14, PR #81).** Constants
  `ARDEN_PHONE` / `ARDEN_PHONE_TEL` in `functions.php`. The thank-you email's contact block lists
  the phone (`tel:` link) between the address and the email, in the template, the approved preview
  sample (kept identical) and the plain-text part. The form's failure message reads "Please try
  again, call us at (732) 917-4956, or email us at …". Verified by rendering the email on the server
  with `wp eval` (nothing sent); John declined a live test send.
- **Vector logo (theme 1.0.5, 2026-12-22, branch `feature/arden-vector-logos`; live once merged).**
  Header, hero and footer use `the-arden-logo-{stone,espresso}.svg`. The PNGs of the same names stay,
  re-rendered from the vector, because email clients do not show SVG (the thank-you email uses the
  Stone one). The share image was rebuilt with the new logo. No page content changes. The "ar" mark
  (site icons, the faint watermark, the form's thank-you) is unchanged; ask Nina for its vector.
- **Cutover runbook as planned (go-live.md §5–6), kept for reference:**
  1. When Rob is done: set `ARDEN_MAIL_FROM` to his exact sender, bump `ARDEN_VERSION`, deploy,
     and send one real test inquiry (team email + thank-you).
  2. DNS (Sterling's DNS contact): the two records above; remove any parked records.
  3. John: Network Admin → Sites → Edit site 5 to `theardennj.com` `/`; Cloudways → Domain
     Management adds `theardennj.com` and `www`; SSL reissued with **every existing property
     domain plus both new ones**.
  4. Back up site 5, then `search-replace` `https://wordpress-1661870-6622382.cloudwaysapps.com/arden-franklin`
     → `https://theardennj.com` (dry run first, JSON-escaped form too; `--skip-columns=guid`).
  5. `wp rewrite flush`, purge every hostname involved, and crawl for leftover `cloudwaysapps`.
  6. `ARDEN_SITE_URL` → `https://theardennj.com` (with `MSYS_NO_PATHCONV=1`), then a manual
     workflow run that must go green with strict TLS.
  7. `blog_public 1`; check `robots.txt` lists `wp-sitemap.xml`.
  8. Search Console: John creates the URL-prefix property; its token goes in `inc/seo.php`.
  9. Verify with `site-qa.py https://theardennj.com/`, plus `www` → apex and `http` → `https`.
  10. Add The Arden to `scripts/maintenance/sites.txt`; record the cutover here and in
      OPERATIONS (network table, TLS list) and README.
  The staging link shows a certificate warning, so it is for internal review only, not for Nina.

### The full-site preview (round 1, 2026-12-16, `feature/arden-full-preview`)

`arden-franklin/preview-full/`, beside the splash (`preview/`, untouched). Five pages: Home,
Residences, Amenities, Neighborhood, Contact. Gallery and Availability wait for real photography
and units. Served at `https://arden-franklin-preview.vercel.app/preview-full/` once merged (the
project root is `arden-franklin/`, so no Vercel change). **Sent to Nina 2026-12-19** (John, "The
Arden Full Website Preview"); waiting on her feedback.

- **A new design, not the Rivergate template.** John chose it after a review of three
  references (2026-12-16): Canterly Place (line-drawn intro, threading rules), Kinsley (split
  panels, stacked type) and Blue Hill (inset-photo collages). Leadership likes a site that
  feels "alive" on desktop and on phones. Motion and layout ideas only; nothing is copied.
  The signature is the client's own contour texture.
- **The home intro** (John: "build the full sequence, tone it down if needed"): the contour lines
  draw, the logo writes on at the centre, the screen splits to open the photo, then the tagline
  rises (about 5 s). It plays once per browser session; any scroll, click or key skips it;
  `?intro=1` replays it for review; reduced-motion visitors see the finished hero. Scrolling the
  hero then opens the photo to the full screen with the splash's "Natural beauty, timeless
  sophistication." To tone it down, shorten the timeline in `assets/js/arden.js` (section 3).
- **Other motion:** headings rise line by line, photos open like a curtain and drift (parallax),
  the introduction's words fill in as they scroll, a contour "thread" draws between sections, a
  scroll-driven marquee, a pinned photo carousel beside the residences panel, residence features
  that swap the pinned photo as each reaches the centre, a place photo that follows the pointer
  (desktop only), a full-screen menu, and an Espresso curtain between pages.
- **Its own stylesheet and script.** `preview-full/assets/css/arden.css` and `assets/js/arden.js`,
  not the theme's `global.css`: anything under `theme/arden-franklin/` deploys to the live
  splash on merge, so the new design stays out of the theme until the WordPress build, when
  `arden.css` becomes the theme's `global.css` and `arden.js` its `main.js` (plain JS, no
  libraries). The pages read the theme's logos, icons, badges and contour SVG without changing
  them. Sharper 1600px logo crops from the SharePoint originals are in
  `preview-full/assets/img/brand/`.
- **Photography is Unsplash stock,** hotlinked and listed in `preview-full/IMAGES.md`; every page
  footer says so. Nothing from the vibe board is used (unknown licence).
- **Fonts.** John (2026-12-16): use the brand faces; Sterling holds the licences. The files are
  not in SharePoint, so Cormorant and Montserrat still stand in; the `@font-face` block at the
  top of `arden.css` is ready to uncomment once the files are in
  `theme/arden-franklin/assets/fonts/`.
- **Copy** reuses the splash's approved text (intro, setting, places, both lists, contact facts).
  New short lines are marked in the HTML comments and listed below.
- **No map.** The US Census geocoder does not know 100 Spangenburg Lane (a new road), so a map pin
  could land in the wrong place; the Neighborhood page shows the address and contact buttons.

**Round 2 (Nina's email and the meeting, 2026-12-21; `feature/nina-round2-previews`):**
- The hero line is now "**Modern** beauty, timeless sophistication." The live splash still says
  "Natural beauty"; nobody has asked for that to change.
- **Pet Friendly removed** from the home list and the Amenities page, along with "in a community
  that welcomes pets" under the Dog Park. The live splash, its email and its JSON-LD still list it.
- **The Setting:** the photo that followed the pointer is gone. On a desktop, hovering a row now
  opens a small square photo at its left, and the number and name slide over for it. It is sized
  to stay between the row's two rules (CSS only, `arden.css` section 13).
- **Residences:** the "Natural light, warm finishes…" paragraph and its label were Stone on a
  light field because `.setting__head p` assumed a dark band; they are now Espresso and green.
- **Logo:** the new vector wordmark (see "Logos" above), as SVG in `preview-full/assets/img/brand/`.
- **Not done: the stock photos.** Nina's Google Drive folder ("THE ARDEN WEBSITE STOCK PHOTOS",
  linked in her 2026-12-21 email) was empty on 2026-12-22, so the Unsplash photos are still in place.

### Open — The Arden

**Copy to confirm with the client (full-site preview).** Ours, not Sterling's:
- The one-line descriptions under each unit feature and amenity (Residences and Amenities pages),
  e.g. "A private place outdoors for morning coffee and the evening air." In particular: does
  **every** residence have a balcony and in-unit laundry, or only some? (Nina's list says
  "Balconies" and "In-Unit Laundry" without "select".)
- Headings: "Every detail, considered.", "A calm place to come home to.", "Life's next chapter,
  at home.", "Enjoy life's next chapter." and "Homes designed for calm, comfortable everyday
  living."
- Should the live splash also change to "Modern beauty" and drop Pet Friendly, to match the full site?
- A map pin or coordinates for 100 Spangenburg Lane, before a map is added.

**Copy to confirm with the client.** None of these is verified with Sterling:
- **What the building is.** Beyond the amenity and unit-feature lists (Nina, round 3), the page
  says only "a new active adult rental community presented by Sterling Properties". The same article describes two four-storey buildings of 30 apartments each; a
  traffic letter in the township's records says 60 apartments in two three-storey buildings.
  Neither figure, nor "luxury", nor any unit mix is on the page.
- **The setting.** Six Mile Run and Colonial Park come from the branding proposal. The D&R Canal
  towpath and the park descriptions (Six Mile Run State Park is part of D&R Canal State Park;
  Colonial Park has the Rudolf W. van der Goot Rose Garden) are public facts added for the page.
  No distances are given; now that the address is known they can be measured with OSRM if
  Sterling wants them.
- **Form fields.** Name, email, phone, ideal move-in timing and questions. Nina (round 3) wants
  all submissions collected plus an auto-responder; delivery to `thearden@spgnj.com` works
  (tested 2026-12-09).

**Waiting on Nina:** sign-off on the amended SOW; whether a leasing office or sales centre will be open before launch; the leasing or
opening timeline; any renderings, floor plans or site photography; and the Ansam and Mont webfont
files (Sterling holds the licences, John 2026-12-16; `.woff2` names in `assets/fonts/README.txt`).

**Next:** forward Nina's un-emailed lead 8 (2026-12-09) by hand (not recorded as done); send Nina
round 2 of the full-site preview and get her stock photos (the Drive folder was empty); then the WordPress build, due end of December. **A copy change now goes in two places,** the preview and the
theme's patterns or block defaults, and once the page exists on Cloudways in a third (patterns
are copy-on-insert).

---

## Where Lafayette Court stands

Property #5 of 10: **Lafayette Court**, 70–74 Hill Street, Morristown, NJ 07960. Brief: Nina
Chichelo's email "Lafayette Court New Website Info & Assets" and her SharePoint share "Lafayette
Court (Morristown, NJ)" (both 2026-12-14). It is a small building with no website of its own;
today it has only a Sterling Portfolio page
(`https://sterlingpropertiesnj.com/sterling-portfolio/lafayette-court/`). The domain
`lafayettecourtnj.com` is registered in Sterling's GoDaddy. Nina's email says a meeting is set
for next Monday.

**Stage: static preview on Vercel (2026-12-14, PR #83).** The client link is
`https://lafayette-morristown-preview.vercel.app/` (Vercel project `lafayette-morristown-preview`,
Root Directory `lafayette-morristown/`), sent to Nina 2026-12-16 as a reply-all on her brief
(Chris and Robert Schupp copied), with the open questions below. The pages are
`lafayette-morristown/preview/{index,availability,gallery,residents}.html`, Bellclair's scope: a
one-page homepage plus Residents, Availability and Gallery. `theme/lafayette-morristown/` holds
only `assets/` (`global.css`, photos, floor plans, logos, site icons, the share image) until the
WordPress fork.

**Naming** (decided 2026-12-14): folder and theme `lafayette-morristown`, PHP prefix
`lafayette_` / `LAFAYETTE_`, CPTs `lc_amenity` / `lc_floor_plan` (ACF groups `group_lc_*`), blocks
`lafayette/*`, button styles `is-style-lafayette-*`. Vercel project `lafayette-morristown-preview`.

**Base: Riverbend, not Bellclair.** The preview (`site.js`, `inquiry-popup.js`, page chrome) and
`global.css` are forked from Riverbend's, which is itself Bellclair's with later fixes (the
inquiry pop-up, the OSM map fallback, the section 29 bridges). Same light-field, dark-band scheme.
When this reaches stage 4, fork the theme from Riverbend 1.0.3+ for the same reason.

**Assets.** Nina's zip (`OneDrive_2026-12-15.zip`, 381 files, 1.68 GB) is unpacked into
ClientOperations `07_Assets/Lafayette Court (Morristown, NJ)/`, synced through OneDrive.
- **Logos:** Primary, Secondary and Marks in SVG, EPS and PDF. Black/white plus a tan `#BA9C84`;
  the crown seal reads "2022". **No brand guide and no fonts** were supplied. The preview uses
  Gilda Display (headings) and Montserrat (labels and body) from Google Fonts as stand-ins that
  match the wordmark's high-contrast serif.
- **Floor plans** (`Updated Floorplans/JPG`): The Morris, 1 bed / 1 bath, 725 SF, Floors 1 & 2;
  The Lafayette, 2 bed / 2 bath, 1,100 SF, eat-in kitchen; The Washington, 2 bed / 2 bath,
  1,100 SF, bay window (an older drawing). Sterling's sheets print `COLUMBIACOURT@SPGNJ.COM`; the
  site's copies were re-rendered from the PDF with `LAFAYETTECOURT@SPGNJ.COM` in the sheet's own
  font (2026-12-22). The originals in SharePoint are unchanged.
- **Photos:** two renovated units, Unit 2 (Dec 2026, the Lafayette layout) and Unit 7 (Sept 2025,
  the Morris layout): white shaker uppers, dark lowers, white quartz, glass showers. The older
  model sets (honey oak, granite) are not used. Decision (John, 2026-12-14): **renovated units
  first**, older sets only for rooms the renovated sets lack. The gallery uses the two renovated
  sets plus one staged Washington bedroom. Staged photos are captioned "virtually staged" in
  the gallery. `Elevator.jpg` in the Amanda Sodano folder is a hallway shot, so it is not used
  as an elevator photo.
- **No video** (the Videos folder is empty).
- **Matterport:** The Morris, `ZuBkm4Xjxxb` (Nina, 2026-12-21; Matterport titles it "Morris II Floor
  Plan"). Nina is sending The Washington's. None supplied for The Lafayette. They go in `PLANS` in
  `preview/site.js`.
- **The seal in "Ready to Move In?"** is Sterling's own `LC_Crown-Mark_Tan.svg`, byte for byte
  (checked 2026-12-22 after John asked).

**Round 2 (Nina's email and the meeting, 2026-12-21; `feature/nina-round2-previews`):** the pop-up
photo is the front entrance (was a badly cropped lobby); the hero line drops "with private balconies
and a washer and dryer in every home"; the Morris 3D tour; the new email everywhere, including the
floor-plan sheets.

**Facts used, with sources:**
| Fact | Source |
|---|---|
| Phone 973.376.0071 | Nina's email |
| Email `lafayettecourt@spgnj.com` | Nina, 2026-12-21 (replaces the provisional `columbiacourt@`) |
| 1 & 2 bedrooms; walk to Morristown's NJ Transit station; elevator; private balconies; in-unit washer/dryer; underground parking garage | Sterling Portfolio page |
| $3,750, 2 bed / 2 bath, 1,100 SF (Apts 2 and 13); EV charging stations; walk-in closets; 9' ceilings; stainless appliances; cats and small dogs allowed | AppFolio listings (`filters[cities][]=Morristown` returns only Lafayette) |
| 70 Hill St = 40.793505, −74.470437 | US Census geocoder |
| Morristown Police non-emergency 973.538.2200; NJNG emergency 1.800.427.5325; JCP&L outage 1.888.544.4877 | townofmorristown.org, njng.com, JCP&L |

**Neighborhood times** (OSRM, measured 2026-12-14 from 70 Hill St; drives are free-flow):
walks to Washington's Headquarters 8 min, Morristown Station 9, Kings 9, Morristown Medical Center
10, South Street 12, Mayo Performing Arts Center 14, the library 14, the Green 15. Drives to
Whole Foods 4 min, the Morris Museum 4, Morristown High School 4, Burnham Park 5, Speedwell Lake 6,
Frelinghuysen Arboretum 6, Fort Nonsense 6, Convent Station 7, Morris Plains Station 7, Fosterfields
8, Saint Elizabeth University 8, Trader Joe's (Florham Park) 9, Drew University 10, The Mall at
Short Hills 16, Newark Airport 31.

### Open — Lafayette Court

**Copy to confirm with the client.** None of these is verified with Sterling:
- **Office hours and where the leasing office is.** Unknown; the page says only "Call or send us
  a message to arrange a visit."
- **Washer/dryer and balconies.** Nina had both taken out of the hero line (2026-12-21) but did not say
  whether they are true of every home; the intro, features, floor-plan and Residents copy still say so.
  The portfolio page and AppFolio say in-unit washer/dryer, but the same
  portfolio page and the AppFolio description also say "washer and dryer hookups". The preview
  says "full-size washer and dryer in every home".
- **Flooring.** The listings say "hardwood floors"; the preview deliberately says nothing about
  flooring (the Rivergate lesson).
- **9-foot ceilings, walk-in closets and balconies in every home,** including The Washington
  (its sheet is an older drawing).
- **Quartz.** Claimed only for "renovated homes". How many units are renovated?
- **Pets.** "Cats and small dogs" from AppFolio; no size limit, fees or deposit stated.
- **The elevator.** Claimed as "elevator service" only, with no claim about the garage.
- **Address form.** The site uses "70–74 Hill Street"; AppFolio and the sheets use "70 Hill St".
- **JCP&L** as Morristown's electric utility (the outage number is JCP&L's; coverage not checked).
- **"Community Rules & Regulations … filed with your lease in the resident portal"** on the
  Residents page is carried over from Riverbend.
- **Sister communities.** The cards are placeholders: Riverbend, Bellclair and Columbia Court
  (Springfield). Bellclair's client-chosen six are the model.
- **No brand guide or font licences.** Are Gilda Display and Montserrat acceptable, or is there a
  brand typeface?

**Maps:** `lafayette-morristown-preview.vercel.app` is on the Maps key's referrers (2026-12-14);
the live preview shows the styled Google map, checked the same day.

**Not yet done:** the WordPress fork.

**Next:** send Nina round 2; add the Washington Matterport when she sends it; her answers to the
open questions above.

---

## Changes made directly in the database

**These are not in the repo and no deploy will reproduce them.** Because patterns are
copy-on-insert, these had to be applied to existing page content by hand. If the site is ever
rebuilt from patterns, re-apply them.

| Post | Change | Backup |
|---|---|---|
| 9 (Home) | `rivergate/contact-form` given `recipientEmail: rivergate@spgnj.com` | `~/premigration/prelaunch-edits/post-9.*.bak` |
| 27 (Contact) | same | `~/premigration/prelaunch-edits/post-27.*.bak` |
| 28 (Residents) | `info@sterlingpropertiesnj.com` → `rivergate@spgnj.com` | `~/premigration/prelaunch-edits/post-28.*.bak` |
| all site 2 content | 2026-10-01 domain cutover — 51 `https://wordpress-1661870-6622382.cloudwaysapps.com/rivergate-bordentown` URLs rewritten to `https://rivergatenj.com` (`guid` left alone); default post 1 "Hello world!" and page 2 "Sample Page" trashed | `~/premigration/domain-cutover/site2-2026-10-01-1854.sql` |
| 9, 13, 25, 28 | 2026-09-30 photo refresh — images swapped to Media Library attachments 82–101; Gallery rebuilt with Residences + Neighborhood rows | `~/premigration/photo-refresh/` (per-post `.bak` + posts/postmeta SQL); also WP revisions 102–105 |
| site 3 (Bellclair) | 2026-10-12 — site created; pages 6–9 inserted from patterns (`blog_public` 0) | `~/premigration/bellclair-setup/network-before-bellclair-2026-10-13-0203.sql` |
| site 3 (Bellclair) | 2026-10-15 — domain cutover: 56 staging URLs on the live pages (114 including revisions) rewritten to `https://bellclair.com` (`guid` left alone) | `~/premigration/domain-cutover/site3-bellclair-2026-10-15-1815.sql` |
| 6–9 (Bellclair) | 2026-10-14 — repaired block-comment escapes that the setup script stripped (OPERATIONS trap 10: the Availability hero read "Pricing u0026 Online Applications"); office hours (6) and lease termination (9) swapped in | `~/premigration/bellclair-setup/site3-before-repair-2026-10-14-2243.sql` + per-page `post-<id>-*.html` |
| 6 (Bellclair Home) | 2026-10-15 — "By appointment only" added above the hours, and the six community cards replaced. The first attempt dropped the last old card's closing tag, so the page stopped rendering after the hours (contact form and cards missing) for a few minutes. It was restored from the backup and re-applied with a structure check (`restore-and-swap-home.php`: same top-level blocks, balanced block comments, nothing unparsed) | `~/premigration/bellclair-setup/post-6-home-20261015-215218.html` |
| site 5 (The Arden) | 2026-12-06 — site created on the staging host (`/arden-franklin/`, `blog_public` 0, timezone America/New_York) by WP-CLI; "Hello world!" (1) and "Sample Page" (2) deleted; theme enabled for blog 5 only; page 5 "Home" inserted from `arden-franklin/page-coming-soon` as the front page. A test lead (6) was created and deleted with mail short-circuited | `~/premigration/arden-franklin-setup/network-before-arden-franklin-2026-12-06-1638.sql` |
| site 5 (The Arden) | 2026-12-09 — domain cutover: `update_blog_details(5)` to `theardennj.com` `/` by WP-CLI (not in Network Admin); 3 staging URLs rewritten to `https://theardennj.com` (`home`, `siteurl`, 1 in page 5; JSON-escaped form 0; `guid` left alone); `blog_public` 1; rewrite rules and object cache flushed | `~/premigration/arden-domain-cutover/wordpress-1661870-6622382-cloudwaysapps-com-arden-franklin--20261209-164050.sql`, `network-wp_blogs-20261209-164052.sql` |
| 5 (The Arden Home) | 2026-12-14 — Phone fact `(732) 917-4956` added between Address and Email in the interest section via `prod.sh edit` (one nested group; structure check passed). Mirrored in the pattern part and preview | `~/premigration/edits/blog5-post5-20261215-032729.html` |
| site 4 (Riverbend) | 2026-11-10 — site created on the staging host (`/riverbend-florhampark/`, `blog_public` 0); theme enabled for blog 4 only; pages 4–7 inserted from patterns | `~/premigration/riverbend-setup/network-before-riverbend-2026-11-10-0254.sql` |
| site 4 (Riverbend) | 2026-11-30 — domain cutover: `wp_blogs` row 4 set to `riverbendatflorhampark.com` `/` by WP-CLI (not in Network Admin); 11 staging URLs rewritten to `https://riverbendatflorhampark.com` (2 in options = `home`/`siteurl`, 9 in page content; JSON-escaped form 0; `guid` left alone); "Hello world!" (1) and "Sample Page" (2) trashed | `~/premigration/domain-cutover/wordpress-1661870-6622382-cloudwaysapps-com-riverbend-florhampark-20261130-190041.sql` |
| 4–7 (Riverbend) | 2026-11-16 — copy trim: 15 text-only edits (Home 3, Availability 3, Gallery 2, Residents 7) via `prod.sh edit`; structure check passed on each. Mirrored in the patterns and preview, so a re-insert keeps them | `~/premigration/riverbend-copy/site4-riverbend-20261117-005408.sql` (blog 4 tables) + `~/premigration/edits/blog4-post{4,5,6,7}-20261117-*.html` |
| network (user `rsadsts`, ID 5) | 2026-10-23 — Rob given FluentSMTP access: user meta `sterling_manage_email = 1`, set by John in Network Admin → Users. Applies on every site he belongs to; role unchanged (Editor). Undo: untick the box, or `wp user meta delete rsadsts sterling_manage_email` | none needed (one meta row) |
| network (site option) | 2026-10-24 — `sterling_lead_bcc = jjosephsen@bruddasindustries.com`: lead emails on every property BCC John while delivery is confirmed (read by Rivergate 1.18.4+ / Bellclair 1.1.4+ / Riverbend 1.0.0+). **Temporary.** Undo: `scripts/prod.sh wp site option delete sterling_lead_bcc --url=rivergatenj.com` | none needed (one option row) |

Also applied by hand on the server: `acf-json/group_rg_amenity.json` (4 fields), because the
deploy workflow excludes that directory. See the ACF section of `OPERATIONS.md`.

**Photo refresh (2026-09-30).** Nina's 9/14/26 Pailas Media set is live. Home CTA, the Amenities
and Residents heroes, the Amenities pool section and every Gallery photo now point at **Media
Library** attachments (IDs 82–101, uploaded at 2400px), so the theme files and patterns no longer
describe those slots — see "one silent behaviour" in `OPERATIONS.md`. The homepage amenity cards
are still theme files: `amenities/amenity-5.jpg` (pool, replaced in place) and
`amenities/dog-run.jpg`. Staged living-room shots deliberately stay in the Floor Plans hero and
homepage Residences section. Source exports: `D:\Downloads\Rivergate New Photos\web-2400\`
(filenames prefixed with Nina's frame number).

---

## Open — client-facing

**Conflicting drive times.** 13 of 30 neighborhood rows show a stale `~N min` estimate in the
description line directly above the measured drive time, so the card displays two different
numbers for the same trip. Worst: Princeton "~20 min" above "27 min drive"; Rider "~20 min" above
"24 min"; Capital Health "~20 min" above "30 min". The measured figures are the accurate ones —
strip the `~N min` fragments from the `$categories` array in
`blocks/neighborhood-explorer/render.php`.

**Four amenities have no photo.** Secured Access, Private Garage Spaces, Elevator Access and
Onsite Maintenance ship an empty image, so selecting them snaps the panel back to the
default clubhouse shot. None of the 66 photos in the 9/14 set shows any of them. Ask Nina for a
fob reader or controlled entry, the detached garages with doors in view, the elevator lobby, and
the maintenance team, shop or vehicle. Note that creating real `rg_amenity` entries is
all-or-nothing (trap 8 in `OPERATIONS.md`), so add them to the `_shared.php` fallback list
instead.

**Sister-property links unverified.** All six point at distinct
`sterlingpropertiesnj.com/sterling-portfolio/<slug>/` pages, but one looks wrong: the card
labelled "Eggert's Crossing" links to `/sterling-portfolio/the-crossings-at-ewing/`. Click all
six and confirm each lands on the right property.

**Awaiting the client:**
- Dog Run copy was written deliberately minimal and is unverified — confirm with Wendy/Nina
  whether it is fenced, its size, hours, seasonal limits
- Three resident documents still outstanding from Nina: Move-In/Move-Out Checklist, Community
  Rules, Renter's Insurance. Resident links currently route to AppFolio or the contact page.

---

## Open — infrastructure

**Google Analytics (started 2026-12-16).** One GA4 account owned by Brudda's, one property per
live site (OPERATIONS → Analytics has the IDs). The theme side is `inc/analytics.php` in all
four live themes (the tag, `generate_lead` on saved leads, phone/email clicks), switched on by
`<PREFIX>_GA_ID`. The four GA properties and streams were created 2026-12-16, with 14-month
retention and Google signals off. Chris is an Administrator. **Live since 2026-12-19** (PR #89:
Rivergate 1.18.5, Bellclair 1.1.5, Riverbend 1.0.4, Arden 1.0.4). Varnish was purged on all four domains, the tag is on logged-out
pages with the right ID, and a logged-out visit to each site showed in GA → Realtime. A browser
logged in to WordPress sends nothing, as designed. Headless-browser test visits were accepted
but never showed in Realtime (GA's bot filter), so test with a real, logged-out browser window.
- **Done 2026-12-19:** `generate_lead` is a key event on all four properties (created ahead of
  the first lead), and each property is linked to its Search Console property.
- **Not yet sent to Nina:** the "Google Analytics is live" email is drafted (2026-12-19) and goes
  out after John and Chris test it together.
- **Odoo:** tracked on the task "All sites: Google Analytics 4" in the Sterling Properties LLC
  project (created 2026-12-19), not on the per-property tasks.
- **Still to do:** John adds Nina as an Administrator himself. After the first real lead on each
  site, confirm `generate_lead` shows under Reports → Key events.
- **Privacy disclosure.** Google's Analytics terms require each site to disclose its use of
  Google Analytics in a privacy policy. One policy can cover every property if it names them and
  every site links it (usually from the footer). It does not need to live on each domain, and
  Google is never given its URL. No site has one, and Sterling has none to link to: the pages on
  `sterlingpropertiesnj.com` are home, about, portfolio, availability, contact, survey and
  thank-you, and `/privacy-policy/` is a 404 (copy constraints, below). John is raising it with
  Sterling.
- Lafayette and later properties get their ID at go-live (`new-property` → go-live §10b).

**Nightly backup failed twice: GitHub could not reach the server over SSH (2026-12-13, -15).**
Both runs stopped in the `cloudways-ssh` action before `backup.sh` started: `ssh-keyscan` got no
answer on port 22 within its 5-second default. The server was up (The Arden's deploy connected at
03:27 and 03:39 UTC on 12-15, either side of the failure), and no secret, script or runner image
had changed. Both failing runs were on AWS-hosted GitHub runners; every Azure-hosted run
succeeded. AWS runners had connected fine eleven times up to 12-02, so something after 12-02
seems to refuse some runner addresses. Likely candidates are Cloudways' brute-force protection
or an SSH IP allowlist. Not confirmed yet.
- A manual re-run on 12-15 succeeded: `Sterling Backups/daily/2026-12-15_0353/`, import-verified.
- PR `fix/backup-ssh-retry`: the action now retries the keyscan (4 tries, 15 s timeout, about
  two minutes) and fails with a clear message. The email now says
  `Backup FAILED at: reach the server over SSH` instead of `setup` with an empty log.
- **Still to do:** check Server → Security in the Cloudways panel for blocked IPs or an SSH
  allowlist. If GitHub's addresses are being blocked, retries will not help. The four deploy
  workflows still inline the old single-attempt keyscan.

**Domain cutover — done 2026-10-01.** DNS, Network Admin and Let's Encrypt were done by John.
After the switch, every image, PDF and in-page link baked into page content still pointed at the
staging host. The new certificate does not cover that host, so all of them broke. They were
rewritten in the database and Varnish was purged. Left over:
- **The network root (blog 1) and Network Admin still live on the staging domain**, which now
  shows a certificate error because the cert covers only `rivergatenj.com`. Accepted for now.
  Decide where the network's primary domain lives before property #2 gets its own domain.
- The Maps key has `rivergatenj.com` in its allowed referrers (John, 2026-10-01).
- `SITE_BASE_URL` now points at `https://rivergatenj.com` (updated 2026-10-01, before PRs #27/#28
  merged).

**Search (SEO) — theme side done in 1.17.0.** `inc/seo.php` sets per-page titles and meta
descriptions, Open Graph/Twitter tags (`assets/images/social/rivergate-share.jpg`, a 1200×630
crop of the hero aerial), and homepage JSON-LD (`WebSite` + `ApartmentComplex` with address,
phone, geo and amenities). It also drops `/contact/` and `/location/` from the sitemap (they
301), and closes `/author/*`, `?author=N`, the logged-out `/wp-json/wp/v2/users` route and the
oEmbed author fields, which all exposed the developer login.
- **Descriptions are client-editable**: a page's Excerpt (block editor sidebar) overrides the
  theme copy. Titles stay in code (`rivergate_seo_pages` filter).
- Everything except the sitemap/author lockdown steps aside if an SEO plugin is activated.
- **Search Console verification** is the `google-site-verification` meta tag in `inc/seo.php`
  (URL-prefix property `https://rivergatenj.com/`, HTML-tag method). The HTML-file method also
  works if the theme serves the file, as Riverbend's `inc/seo.php` does; never put it in the
  network-shared web root, where every property's domain would serve it. Do not remove it: Google
  re-checks it. **A property fork must drop or replace this token.**
- Still open, none of it ours to do: Google Business Profile, the link from the Sterling portfolio page, listing-site URLs. Tracked
  with the user outside the repo.
- **Copy bug on the live Availability page**: "Compare all eight layouts" — there are nine.
  It is page content (DB), so fix it in wp-admin, and in `patterns/page-availability.php`.

**Mail — configured 2026-10-23 by Rob.** Not Google Workspace as planned: an SMTP relay
(`outbound.mailhop.org`), with two connections, **Rivergate Website <Rivergate@spgnj.com>**
(default) and **Bellclair Website <Bellclaire@spgnj.com>**. Rob could not tie the forms to a
connection because FluentSMTP routes by From address and the themes set none, so everything used
the default; Rivergate 1.18.4 / Bellclair 1.1.4 fix that (OPERATIONS → Mail). Rivergate's tour
form delivered on 2026-10-23 (FluentSMTP log, blog 2). **Next:** with the user's approval, one
tour-form and one pop-up submission per site, checking the From name, the BCC copy and "Emailed
to …" under Leads; then delete `sterling_lead_bcc`.

**SMTP owner (2026-10-23):** Rob at Sterling IT (`rsadsts`, an Editor on both sites) configures
FluentSMTP himself, so the app password never passes through us. **Access granted 2026-10-23**:
John ticked "Can manage email settings" on Rob in Network Admin → Users (OPERATIONS → Mail).
Verified on production: Rob has `sterling_manage_email` on rivergatenj.com and bellclair.com,
is still an Editor on both, and does not have `manage_options`. The settings are network-wide, so
he configures once, on either site, and every property sends with it. Done 2026-10-23 (above).

**Backups and updates are automated (branch `feature/maintenance-automation`, 2026-10-20)** —
nightly verified backups to SharePoint, and a weekly update run with smoke test and automatic
rollback; see OPERATIONS → "Backups & updates". **Not live until:**
- the Entra app, the SharePoint grant and the `M365_*`/`SP_DRIVE_ID` secrets exist (OPERATIONS
  one-time setup);
- the PR is merged (schedules only run from `main`);
- someone confirms Cloudways server backups are on in the panel.

A dry run on 2026-10-21 found core at 7.0.7 (WordPress's own minor auto-update had already
applied it). **WordPress 7.1.3 is a major release and is held** for manual approval. Updates
were waiting for ACF 6.8.4 → 6.8.10, FluentSMTP 2.3.1 → 2.4.1, Akismet, Breeze (inactive), and
the twentytwentythree and twentytwentyfour default themes. The first real run should be
watched. `wp-content/plugins/fluent-smtp/` is owned by the SSH user with mode 755/644. It was
installed over WP-CLI, so WordPress itself cannot update it from wp-admin. The update run's
permission pass (`g+w` on files the SSH user owns) fixes that on its first run.

**Cosmetic.** A 48-byte junk file with an unprintable glyph name sits at the root of
`rivergate-bordentown/` — residue of a mistyped shell redirect. Deliberately left for now.

---

## Decisions already made

Recorded so they are not relitigated.

- **Amenities run on the hardcoded fallback**, not the CPT. Deliberate until the client is ready
  to enter all ten in one pass.
- **Breeze and Object Cache Pro stay off** through launch. Varnish already handles page caching;
  Object Cache Pro is worth revisiting when more sites are live.
- **Contact and Location pages are folded into the homepage** and 301 to `/#contact` and
  `/#neighborhood`. The standalone pages still exist but are unlinked.
- **Floor plans are sorted smallest → largest by square footage** in code
  (`rivergate_sort_plans_by_sqft`), which overrides drag-to-reorder in wp-admin. Remove that call
  to hand ordering back to `menu_order`.
- **`admin_email` stays with the developer** through launch so WordPress system notices are not
  lost; hand it to the client afterward.
- **New properties fork from Bellclair** (2026-10-16), both the theme and the preview, not
  Rivergate. Bellclair carries the block-gap, communities-markup and map-fallback fixes, and its
  preview has no inline layout CSS. The `new-property` skill has the details.
- **Branching:** short-lived `feature/` / `fix/` / `docs/` branches cut from `main` and PR'd
  straight to `main`, deleted on merge (2026-10-16). There is no `dev` branch.
- **Procedures live in `.claude/skills/`** (`edit-site-dev`, `edit-site-prod`, `new-property`),
  with repeatable steps in `scripts/` (see OPERATIONS → "Helper scripts"). The skills hold no
  per-property facts; those stay in this file.

### Still undecided

**Should git own ACF field group definitions?** The deploy workflow currently excludes
`acf-json/` so production owns them. Defensible, but field groups are closer to code than
content. Decide before forking the next nine properties — see `OPERATIONS.md`.

---

## Client-verified copy constraints

Accuracy rules confirmed with the client. **Do not reintroduce these errors.**

- **The River Line is a neighborhood amenity, not a property amenity.** It may be described as
  nearby; it must never be listed among the community's own amenities.
- **Flooring is "hardwood-like."** Never "hardwood" and never "carpet."
- **Maintenance is "onsite," not "full-time."** The client had "Full-Time" removed (2026-10-02);
  do not describe the maintenance team as full-time anywhere.
- **Email convention is `@spgnj.com`** (cf. `Canterly@spgNJ.com`), not `@sterlingpropertiesnj.com`.
- **Never link `sterlingproperties.com`** — an unrelated firm in Washington/Oregon. The correct
  domain is `sterlingpropertiesnj.com`.
- **There is no privacy policy page.** `sterlingpropertiesnj.com/privacy-policy/` returns 404, so
  do not link it.
- Drive times shown in the neighborhood map are **real routing figures** measured from 500 Bluff
  View Circle, not estimates. Re-measure rather than guess if a location is added or moved.
