# Changelog for Høringsportal

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic
Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [4.18.9] -

* npm audit (PR to be opened; replace with its link)
  * Fixed the theme's npm audit: updated cross-spawn, semver and terser, and css-what (through an override) to versions
    without known vulnerabilities
* [PR-713](https://github.com/itk-dev/deltag.aarhus.dk/pull/713)
  * Dialogue report: categories and the input in them are sorted by interactions (input, agree votes and comments),
    most first
  * Dialogue report: each category shows its share of all interactions as a percentage and a bar
  * Dialogue report: agree votes and comments are shown below the input's title and the comments' heading
  * Dialogue report: guidance and explanations are shown in the same info box everywhere
  * Dialogue report: bigger navigation icons
* [PR-711](https://github.com/itk-dev/deltag.aarhus.dk/pull/711)
  * Project timeline: placement at the top or the bottom of the project page
  * Project timeline: upcoming items at the top of the vertical timeline
  * Project timeline: editable title for the "today" item (at most 50 characters)
  * Project timeline: opens horizontally on desktop when it has 8 or more items
  * Project timeline: shows an item's card when hovering its dot in the vertical timeline's navigation
  * Project timeline: legend colors match the timeline
  * Visual regression tests: dates get fixed texts where their width changes the layout
* [PR-710](https://github.com/itk-dev/deltag.aarhus.dk/pull/710)
  * Added visual regression testing
  * Added `task fixtures:load -- --no-pretix` to load fixtures without pretix: the public meetings with pretix signup
    are now in the `hoeringsportal_public_meeting_pretix_fixtures` module
  * Fixed fixtures so they load the same every time (menu item dependency, order of dialogues)

## [4.18.8] - 2026-12-17

* Added iframe paragraph to courses and public meetings

## [4.18.7] - 2026-12-10

* [PR-709](https://github.com/itk-dev/deltag.aarhus.dk/pull/709)
  * Added analyse.aarhuskommune.dk to allowed iframe domains

## [4.18.6] - 2026-12-09

* Webforms security update.

## [4.18.5] - 2026-12-07

* [PR-707](https://github.com/itk-dev/deltag.aarhus.dk/pull/707)
  Updated pretix API client
* [PR-701](https://github.com/itk-dev/deltag.aarhus.dk/pull/701)
  * Added Advanced Queue Add-ons module
  * Updated project template
  * Added missing config for log_stdout
* [PR-703](https://github.com/itk-dev/deltag.aarhus.dk/pull/703)
  * Added survey-xact to the accepted iframe domains
* [PR-694](https://github.com/itk-dev/deltag.aarhus.dk/pull/694)
  * Added CPR lookup audit logging
  * Changed afgørelse to offentliggørelse
* [PR-702](https://github.com/itk-dev/deltag.aarhus.dk/pull/702)
  * Added additional view page for heyloyalty with array
* [PR-694](https://github.com/itk-dev/deltag.aarhus.dk/pull/694)
  * Added CPR lookup audit logging

## [4.18.4] - 2026-11-30

* Updated Drupal core to 11.4.14 (security update).
* Updated the packages with security advisories: symfony/* (v7.4.24, v7.4.25 and
  v8.1.12), twig/twig v3.31.1 and league/csv 9.30.0.
* Updated the itkdev-docker templates. nginx blocks the Drupal maintenance scripts
  and sends only valid CSS and JS aggregate names to PHP.
* [PR-703](https://github.com/itk-dev/deltag.aarhus.dk/pull/703)
  * Changed afgørelse to offentliggørelse
* [PR-702](https://github.com/itk-dev/deltag.aarhus.dk/pull/702)
  * Added additional view page for heyloyalty with array
* [PR-704](https://github.com/itk-dev/deltag.aarhus.dk/pull/704)
  * Added survey-xact to the accepted iframe domains
* [PR-694](https://github.com/itk-dev/deltag.aarhus.dk/pull/694)
  * Added CPR lookup audit logging

## [4.18.3] - 2026-11-19

* [PR-700](https://github.com/itk-dev/deltag.aarhus.dk/pull/700)
  * Modified service dependency
* [PR-697](https://github.com/itk-dev/deltag.aarhus.dk/pull/697)
  * Applied Drupal core security updates
  * Updated [drupal/webprofiler](https://www.drupal.org/project/webprofiler) and [drupal/scheduler](https://www.drupal.org/project/scheduler)
  * Ignored some abandoned packages during composer audit

## [4.18.2] - 2026-11-18

* [PR-698](https://github.com/itk-dev/deltag.aarhus.dk/pull/698)
  * Security update drupal/core 11.4.11 => 11.4.13 ([PSA-2026-11-16](https://www.drupal.org/psa-2026-11-16),
    SA-CORE-2026-017, SA-CORE-2026-018)
  * Updated masterminds/html5 and symfony/* packages that drupal/core-recommended 11.4.13 requires
  * Security update drupal/scheduler 2.3.0 => 2.3.1 (SA-CONTRIB-2026-306) and
    drupal/file_resup 2.0.5 => 2.0.6 (SA-CONTRIB-2026-338)
  * Security update phpseclib/phpseclib 3.0.57 => 3.0.58 and symfony/http-client v7.2.0 => v7.4.23
  * Updated itk-dev/azure-ad-delta-sync-drupal 2.0.1 => 2.0.2 to allow symfony/http-client 7.4
  * Ignored the abandoned oomphinc/composer-installers-extender in composer audit.
    It runs only during composer install and has no known security advisories.

## [4.18.1] - 2026-11-09

* [PR-695](https://github.com/itk-dev/deltag.aarhus.dk/pull/695)
  * Updated translations extractor and translations
  * Updated npm package (security)
  * Updated config
  * Replaced use of deprecated functions
* [PR-692](https://github.com/itk-dev/deltag.aarhus.dk/pull/692/)
  * Updated core and contrib modules
* [PR-682](https://github.com/itk-dev/deltag.aarhus.dk/pull/682)
  * Added itk_iframe_field module
  * Added full screen link to iframe fields
* [PR-688](https://github.com/itk-dev/deltag.aarhus.dk/pull/688)
  * Added dialogue report (HTML and PDF via Gotenberg)
* [PR-690](https://github.com/itk-dev/deltag.aarhus.dk/pull/690)
  * Added map images of proposal locations to the dialogue report
  * Added proposal images to the dialogue report
* [PR-677](https://github.com/itk-dev/deltag.aarhus.dk/pull/677)
  * Added anonymization to citizen proposal

## [4.17.9] - 2026-10-26

* [PR-693](https://github.com/itk-dev/deltag.aarhus.dk/pull/693)
  * Updated docker compose setup to use maintained nginx/nginx-unprivileged image

## [4.17.8] - 2026-10-14

* [PR-685](https://github.com/itk-dev/deltag.aarhus.dk/pull/691)

## [4.17.7] - 2026-09-23

* [PR-685](https://github.com/itk-dev/deltag.aarhus.dk/pull/685)
  * Security update to webform module and drupal core

## [4.17.5] - 2026-09-15

* [PR-683](https://github.com/itk-dev/deltag.aarhus.dk/pull/683)
  * Fixed dialogue bug in timeline view
  * Fixed bug septima cdn reference

## [4.17.4] - 2026-08-28

* [PR-681](https://github.com/itk-dev/deltag.aarhus.dk/pull/681)
  * Changed image dimensions of responsive small image
  * Fixed twig bug in view

## [4.17.3] - 2026-08-14

* [PR-680](https://github.com/itk-dev/deltag.aarhus.dk/pull/680)
  * Changed sorting of dialogue proposal view

## [4.17.2] - 2026-08-13

* [PR-679](https://github.com/itk-dev/deltag.aarhus.dk/pull/679)
  * Fixed issue with files uploaded to Deskpro becoming temporary
* [PR-678](https://github.com/itk-dev/deltag.aarhus.dk/pull/678)
  * Fixed bug project timeline element display

## [4.17.1] - 2026-08-11

* [PR-676](https://github.com/itk-dev/deltag.aarhus.dk/pull/676)
  * Fixed bug in scheduler permissions

## [4.17.0] - 2026-06-15

* [PR-669](https://github.com/itk-dev/deltag.aarhus.dk/pull/669)
  * Remove deprecated chx/drupal-issue-fork dependency
  * Remove translation of category on field type definitions

* [PR-672](https://github.com/itk-dev/deltag.aarhus.dk/pull/672)
  * Updated proposal view to use random sorting

* [PR-673](https://github.com/itk-dev/deltag.aarhus.dk/pull/673)
  * Updated display of like button.

* [PR-671](https://github.com/itk-dev/deltag.aarhus.dk/pull/671)
  * Updated drupal core 11.3.10 -> 11.3.16
  * Update phpoffice/phpspreadsheet (Security)
  * Update drupal/xls_serialization (minor)
  * Update drupal/views_data_export (minor)
  * Update dompdf/dompdf v2.x -> v3.x (major)
  * Update drupal/hoeringsportal_data (Security)
  * Update drupal/paragraphs (Security)

* [PR-667](https://github.com/itk-dev/deltag.aarhus.dk/pull/667)
  7805: Added display of owner name om proposal

* [PR-666](https://github.com/itk-dev/deltag.aarhus.dk/pull/666)
  7740: Used blob ID as attachment index in Deskpro API call

* [PR-664](https://github.com/itk-dev/deltag.aarhus.dk/pull/664)
  7554: Added "decision" in content types in filter options

* [PR-660](https://github.com/itk-dev/deltag.aarhus.dk/pull/660)
  * Updated Septima to use latest cdn and adress tool instead of dawa
  * Removed final traces of dawa from project

* [PR-663](https://github.com/itk-dev/deltag.aarhus.dk/pull/663)
  7577: Updated handling of start and end times on timeline

* [PR-662](https://github.com/itk-dev/deltag.aarhus.dk/pull/662)
  7590: Fixed typo in date format ID reference

* [PR-659](https://github.com/itk-dev/deltag.aarhus.dk/pull/659)
  Updated docker templates and updated yaml linting

* [PR-658](https://github.com/itk-dev/deltag.aarhus.dk/pull/658)
  * Replaced DAWA address autocomplete with Adressevaelger in hoeringsportal_forms and hoeringsportal_deskpro
  * Added Adressevaelger token configuration in admin settings
  * Removed nicoeg/dawa dependency from hoeringsportal_deskpro
  * Updated itk_pretix to use branch without DAWA dependency

* [PR-656](https://github.com/itk-dev/deltag.aarhus.dk/pull/656)
  * Add release date and expire date to decisions
  * Update decision view
  * Update decision display
  * Remove audit from github actions

* [PR-654](https://github.com/itk-dev/deltag.aarhus.dk/pull/654)
  Updated OIDC development setup

## [4.16.10] - 2026-08-07

* [PR-674](https://github.com/itk-dev/deltag.aarhus.dk/pull/674)
  Deskpro file attachments

## [4.16.9] - 2026-07-01

* [PR-668](https://github.com/itk-dev/deltag.aarhus.dk/pull/668)
  7833: Added Excel export of a dialogue with proposals and comments

## [4.16.8] - 2026-05-21

* [PR-657](https://github.com/itk-dev/deltag.aarhus.dk/pull/657)
  * Updated drupal core

## [4.16.7] - 2026-05-12

* [PR-653](https://github.com/itk-dev/deltag.aarhus.dk/pull/653)
  * Update config for dialogue proposal
  * Update config for decision

* [PR-652](https://github.com/itk-dev/deltag.aarhus.dk/pull/652)
  * Update php spreadsheet

## [4.16.6] - 2026-05-05

* [PR-650](https://github.com/itk-dev/deltag.aarhus.dk/pull/650)
  * Update styling for video display
  * Add likes back

## [4.16.5] - 2026-04-21

* [PR-648](https://github.com/itk-dev/deltag.aarhus.dk/pull/648)
  * Update video display (7104)
  * Fix timeline issue (7196 - 7197)
  * Fix permission bug for activities (7217)
  * Update fixture

* [PR-649](https://github.com/itk-dev/deltag.aarhus.dk/pull/649)
  * Fix deprecation in hoeringsportal_deskpro
  * Fix display bug in dialogue file_resup module

## [4.16.4] - 2026-04-17

* [PR-645](https://github.com/itk-dev/deltag.aarhus.dk/pull/645)
  Use correct (and supported) fetch mode

## [4.16.3] - 2026-04-17

* [PR-637](https://github.com/itk-dev/deltag.aarhus.dk/pull/644)
  * Update drupal core to 11.3.7

## [4.16.2] - 2026-04-16

* [PR-629](https://github.com/itk-dev/deltag.aarhus.dk/pull/629)
  * Update drupal core to 11.3
  * Update additional modules
  * Update config to match d11
* [PR-638](https://github.com/itk-dev/deltag.aarhus.dk/pull/638)
  Changed flags templates to use html button instead of anchor tag.

## [4.16.1] - 2026-03-23

* [PR-640](https://github.com/itk-dev/deltag.aarhus.dk/pull/640)
  Use string value when truncating
* [PR-639](https://github.com/itk-dev/deltag.aarhus.dk/pull/639)
  Hid “Hide in timeline” from display

## [4.16.0] - 2026-03-09

* [PR-635](https://github.com/itk-dev/deltag.aarhus.dk/pull/635)
  Updated itk_pretix module and migrated contact mail
* [PR-634](https://github.com/itk-dev/deltag.aarhus.dk/pull/634)
  Added “Hide hearing replies” option
* [633](https://github.com/itk-dev/deltag.aarhus.dk/pull/633)
  Added handling of orphaned timeline note paragraphs.
* [PR-630](https://github.com/itk-dev/deltag.aarhus.dk/pull/630)
  * Updated accessibility
  * Added back to dialogue buttons.

## [4.15.2] - 2026-02-26

## [4.15.1] - 2026-02-25

* [PR-611](https://github.com/itk-dev/deltag.aarhus.dk/pull/611)
  Added windowed dot navigation on mobile horizontal timeline view
* [PR-610](https://github.com/itk-dev/deltag.aarhus.dk/pull/610)
  Added hover effect to reveal accent colors on upcoming timeline cards
* [PR-593](https://github.com/itk-dev/deltag.aarhus.dk/pull/593)
  * Add project timeline
  * Add project reference fields to several node types to display on timeline
  * Add paragraph for adding custom elements to timeline
  * Add CLAUDE.md file to project

## [4.15.0] - 2026-02-25

* [PR-590](https://github.com/itk-dev/deltag.aarhus.dk/pull/590)
  Deleted old timeline.

## [4.14.7] - 2026-02-19

* [PR-631](https://github.com/itk-dev/deltag.aarhus.dk/pull/631)
  Updated citizen proposal view. Added “All citizen proposal supporters” view.

## [4.14.6] - 2026-01-29

* [PR-626](https://github.com/itk-dev/deltag.aarhus.dk/pull/623)
  Invalidate node cache when node is flagged.

## [4.14.5] - 2026-01-29

* [PR-623](https://github.com/itk-dev/deltag.aarhus.dk/pull/623)
  Add nginx block of bots to flags
* [PR-624](https://github.com/itk-dev/deltag.aarhus.dk/pull/624)
  Fixed issue with project status
* [PR-625](https://github.com/itk-dev/deltag.aarhus.dk/pull/625)
  Updated paragraph layout

## [4.14.4] - 2026-01-27

* [PR-588](https://github.com/itk-dev/deltag.aarhus.dk/pull/588)
  Added area and age span selection to dialogue proposal form
* [PR-591](https://github.com/itk-dev/deltag.aarhus.dk/pull/591)
  * Cleaned up local OIDC setup
  * Added test server OIDC setup
* [PR-590](https://github.com/itk-dev/deltag.aarhus.dk/pull/590)
  Deleted old timeline.
* [PR-587](https://github.com/itk-dev/deltag.aarhus.dk/pull/587)
  Cleaned up translations
* [PR-586](https://github.com/itk-dev/hoeringsportal/pull/586)
  * Added course content type
  * Added activity wrapper for public_events and courses
* [PR-576](https://github.com/itk-dev/deltag.aarhus.dk/pull/576)
  Updates translations and added translations handling to deployment
* [PR-584](https://github.com/itk-dev/deltag.aarhus.dk/pull/584)
  Removed field_deskpro_department_id from public_meeting content type
* [PR-585](https://github.com/itk-dev/deltag.aarhus.dk/pull/585)
  Added translations to multiple modules

## [4.14.3] - 2026-01-16

* [589](https://github.com/itk-dev/deltag.aarhus.dk/pull/589)
  Fixed bug in dialog proposal view

## [4.14.2] - 2025-12-17

* [583](https://github.com/itk-dev/deltag.aarhus.dk/pull/583)
  Fixed bug in project display of status and terms

## [4.14.1] - 2025-12-17

* [PR-550](https://github.com/itk-dev/deltag.aarhus.dk/pull/550)
  5603: Aligned development service config with prod config
* [PR-579](https://github.com/itk-dev/deltag.aarhus.dk/pull/579)
  Applied security patches
* [PR-581](https://github.com/itk-dev/deltag.aarhus.dk/pull/581)
  * Update to ClamAV 1.4 (cf. <https://blog.clamav.net/2025/11/clamav-signature-retirement-announcement.html>).
* [PR-580](https://github.com/itk-dev/deltag.aarhus.dk/pull/580)
  Centralized color management using CSS custom properties
  * Added `_color-tokens.scss` with primitive and semantic tokens
  * Using OKLCH color space with hex fallbacks for older browsers
  * Migrated all module SCSS files to use CSS custom properties
  * Prepared architecture for future dark mode and high-contrast themes

## [4.14.0] - 2025-12-16

* [PR-578](https://github.com/itk-dev/deltag.aarhus.dk/pull/578)
  * Let citizens cancel comments
  * Added "(edited)" on edited content
* [PR-574](https://github.com/itk-dev/deltag.aarhus.dk/pull/574)
  Added settings for Anonymous edit
* [PR-572](https://github.com/itk-dev/deltag.aarhus.dk/pull/572)
  Updated anonymous edit UI
* [PR-564](https://github.com/itk-dev/deltag.aarhus.dk/pull/564)
  Added hoeringsportal_anonymous_edit module
* [PR-569](https://github.com/itk-dev/deltag.aarhus.dk/pull/569)
  * Align use of type, department and area in relevant content types
* [PR-567](https://github.com/itk-dev/deltag.aarhus.dk/pull/567)
  * Added skip-ssl flag to queries in readme regarding test-setup of deskpro
* [PR-557](https://github.com/itk-dev/deltag.aarhus.dk/pull/557)
  * Change dialogue proposal backend
  * Add seperate view for dialogue proposal comments
  * Deny access for admin comments tab in general
  * Update user permissions
  * Add access restrictions on unpublished comments
  * Override default dialogue form
  * Add promoted content feature
  * Updated Drupal core 10.5.2 => 10.5.6
  * Updated accessibility
  * Add breadcrumb to dialogue
  * Add map to dialogue
  * Add map default display

* [PR-555](https://github.com/itk-dev/deltag.aarhus.dk/pull/555)
  * Add underline to active navigation.
  * Adjust header witdt
* [PR-556](https://github.com/itk-dev/deltag.aarhus.dk/pull/556)
  * Change OIDC container

* [PR-553](https://github.com/itk-dev/deltag.aarhus.dk/pull/553)
  * Add animated svg icons comment, reply, thumbs-up

* [PR-552](https://github.com/itk-dev/deltag.aarhus.dk/pull/552)
  * Add styling for dialog proposal categories

* [PR-551](https://github.com/itk-dev/deltag.aarhus.dk/pull/551)
  * Remove old video field and disabled Azure video module
  * Enable Comments module
  * Add Support comment flag
  * Add Honeypot module
  * Add ITK Video module and Video paragraph for Video Tool

## [4.13.2] - 2025-12-01

* [PR-570](https://github.com/itk-dev/deltag.aarhus.dk/pull/570)
  Fixed issue with "Hidden signup" not being handled in templates

## [4.13.1] - 2025-09-15

* [PR-548](https://github.com/itk-dev/deltag.aarhus.dk/pull/548)
  5479: Fixed handling of draft citizen proposals

## [4.13.0] - 2025-09-02

* [PR-545](https://github.com/itk-dev/deltag.aarhus.dk/pull/545)
  Fixed issue with public meeting details not being shown.

## [4.12.0] - 2025-08-26

* [PR-543](https://github.com/itk-dev/deltag.aarhus.dk/pull/543)
  5248: Fixed permission name (`edit` → `update`)
* [PR-542](https://github.com/itk-dev/deltag.aarhus.dk/pull/542)
  Added Page editor role

## [4.11.1] - 2025-08-22

* [PR-539](https://github.com/itk-dev/deltag.aarhus.dk/pull/539)
  Fixed public meeting summary view
* [PR-537](https://github.com/itk-dev/deltag.aarhus.dk/pull/537)
  5209: Cleaned up public meeting summary view
* [PR-538](https://github.com/itk-dev/deltag.aarhus.dk/pull/538)
  Update project page styling - Closes issues #536

## [4.11.0] - 2025-07-01

* [PR-533](https://github.com/itk-dev/deltag.aarhus.dk/pull/533)
  Show deadline date on hearing teaser instead of startdate - Closes issues #532
* [PR-531](https://github.com/itk-dev/deltag.aarhus.dk/pull/531)
  Added custom toolbar visibility logic (replacing [Toolbar
  Visibility](https://www.drupal.org/project/toolbar_visibility))
* [PR-530](https://github.com/itk-dev/deltag.aarhus.dk/pull/530)
  * Updated contrib modules to support d11
  * Updated custom modules and themes to support d11
  * Removed spaceless filter about to be deprecated
  * Removed unused module
* [PR-528](https://github.com/itk-dev/deltag.aarhus.dk/pull/528)
  Aligned `composer.json` with <https://github.com/drupal-composer/drupal-project/blob/10.x/composer.json>
* [PR-526](https://github.com/itk-dev/deltag.aarhus.dk/pull/526)
  * Updated docker compose setup
  * Linted YAML
* [PR-523](https://github.com/itk-dev/hoeringsportal/pull/523)
  Update public meeting template to use new base-card approach for teasers
* [PR-463](https://github.com/itk-dev/hoeringsportal/pull/463)
  3893: Avoid `<strong>` in translation
* [PR-451](https://github.com/itk-dev/hoeringsportal/pull/451)
  * Enabled multiple pretix dates on public meetings
  * Updated fixtures with multipe date examples (and pretix orders)

## [4.10.3] - 2025-08-13

* [PR-534](https://github.com/itk-dev/deltag.aarhus.dk/pull/534)
  * Fixed handling of empty dates. Updated npm package (security).
  * Use teaser image instead of full image. Supportticket: 373

## [4.10.2] - 2025-07-03

* [PR-529](https://github.com/itk-dev/hoeringsportal/pull/529)
  Added [Site Status Message](https://www.drupal.org/project/site_status_message) module.

## [4.10.1] - 2025-06-30

* [PR-522](https://github.com/itk-dev/hoeringsportal/pull/522)
  Fixes issues described in [#521](https://github.com/itk-dev/deltag.aarhus.dk/issues/521)

## [4.10.0] - 2025-04-22

* [PR-515](https://github.com/itk-dev/deltag.aarhus.dk/pull/515)
  4721: Reset pretix date cardinality
* [PR-516](https://github.com/itk-dev/deltag.aarhus.dk/pull/516)
  Updated npm packages (after audit issues)
* [PR-509](https://github.com/itk-dev/hoeringsportal/pull/509)
  * Remove excess space between sections
* [PR-508](https://github.com/itk-dev/deltag.aarhus.dk/pull/508)
  * Allowed project editor to edit URL aliases
  * Updated project fixtures
* [PR-499](https://github.com/itk-dev/hoeringsportal/pull/499)
  * Url pattern in audit log
* [PR-502](https://github.com/itk-dev/deltag.aarhus.dk/pull/502)
  Updated citizen proposal overview
* [PR-500](https://github.com/itk-dev/deltag.aarhus.dk/pull/500)
  Added citizen proposal overview
* [PR-501](https://github.com/itk-dev/deltag.aarhus.dk/pull/501)
  Updated composer packages and modules
* [PR-492](https://github.com/itk-dev/hoeringsportal/pull/492)
  * Updated Danish translations of names of days
* [PR-498](https://github.com/itk-dev/hoeringsportal/pull/498)
  Fix broken design on public meeting page
* [PR-487](https://github.com/itk-dev/hoeringsportal/pull/487)
  Added statistics
* [PR-428](https://github.com/itk-dev/hoeringsportal/pull/428)
  Upgraded to PHP 8.4
* [PR-494](https://github.com/itk-dev/hoeringsportal/pull/494)
  * Add config for default teaser images
* [PR-480](https://github.com/itk-dev/hoeringsportal/pull/480)
  * New paragraph section for content promotion
* [PR-475](https://github.com/itk-dev/hoeringsportal/pull/475)
  * New landingpage hero
* [PR-490](https://github.com/itk-dev/hoeringsportal/pull/490)
  * Added hearing reply fixtures
  * Fixed ticket author template
* [PR-489](https://github.com/itk-dev/hoeringsportal/pull/489)
  Feat: Redesigned teaser cards that makes the cards easier to distinguish from each other when listed on the same page.
* [PR-491](https://github.com/itk-dev/hoeringsportal/pull/491)
  Optimized development setup

## [4.9.3] - 2025-06-04

* [PR-511](https://github.com/itk-dev/deltag.aarhus.dk/pull/511)
  * Allowed roles to unpublish content

## [4.9.2] - 2025-06-04

* [PR-510](https://github.com/itk-dev/deltag.aarhus.dk/pull/510)
  * Allowed roles to publish content
  * Applied security update to node modules in custom theme

## [4.9.1] - 2025-04-23

* [PR-497](https://github.com/itk-dev/hoeringsportal/pull/497)
  Added and configured Publish content module

## [4.9.0] - 2025-03-25

* [PR-484](https://github.com/itk-dev/hoeringsportal/pull/484)
  Added token to `arduino/setup-task`
* [PR-483](https://github.com/itk-dev/hoeringsportal/pull/483)
  Made exports consistent
* [PR-482](https://github.com/itk-dev/hoeringsportal/pull/482)
  * Updated role permissions
  * Updated user fixtures to create a user for each role

## [4.8.7] - 2025-04-04

* [PR-488](https://github.com/itk-dev/hoeringsportal/pull/488)
  Fixed “Log off” URL

## [4.8.6] - 2025-04-02

* [PR-479](https://github.com/itk-dev/hoeringsportal/pull/479)
  Security updated Drupal core and contrib modules

## [4.8.5] - 2025-03-31

* [PR-486](https://github.com/itk-dev/hoeringsportal/pull/486)
  Added media permissions to public meeting editor role

## [4.8.4] - 2025-03-27

* [PR-485](https://github.com/itk-dev/hoeringsportal/pull/485)
  Cleaned up form helper
* [PR-472](https://github.com/itk-dev/hoeringsportal/pull/472)
  * Translated search page to Danish
  * Updated custom Danish translations (exported from production site)

## [4.8.3] - 2025-03-24

* [PR-473](https://github.com/itk-dev/hoeringsportal/pull/473)
  Allowed citizen proposal editors to view unpublished citizen proposals.

## [4.8.2] - 2025-03-19

* [PR-474](https://github.com/itk-dev/hoeringsportal/pull/474)
  * Patched role permissions
  * Cleaned up frontend admin menu

## [4.8.1] - 2025-03-17

* [PR-471](https://github.com/itk-dev/hoeringsportal/pull/471)
  * Fixed placement of “Social buttons”
  * Updates site name

## [4.8.0] - 2025-03-13

* [PR-467](https://github.com/itk-dev/hoeringsportal/pull/467)
  Added date validation on new hearings
* [PR-458](https://github.com/itk-dev/hoeringsportal/pull/458)
  Cleaned up actions
* [PR-380](https://github.com/itk-dev/hoeringsportal/pull/380)
  Added department access check.
* [PR-449](https://github.com/itk-dev/hoeringsportal/pull/449)
  Set correct Danish pluralization. Remove superfluous docker service.
* [PR-447](https://github.com/itk-dev/hoeringsportal/pull/447)
  * Add hoeringsportalen module for configuring [os2web_audit](https://github.com/OS2web/os2web_audit)
* [PR-446](https://github.com/itk-dev/hoeringsportal/pull/446)
  Cleaned up archiving code and added web profiler
* [PR-445](https://github.com/itk-dev/hoeringsportal/pull/445)
  Corrected Danish pluralization
* [PR-441](https://github.com/itk-dev/hoeringsportal/pull/441)
  Add and enable [delta sync](https://github.com/itk-dev/azure-ad-delta-sync-drupal)
  Add [mock idp api](https://github.com/dotronglong/faker) and documentation of said
  Add bash script (test-delta-sync) to test delta sync
  Add fixtures with oidc users
* [PR-442](https://github.com/itk-dev/hoeringsportal/pull/442)
  Cleaned up fixtures
* [PR-440](https://github.com/itk-dev/hoeringsportal/pull/440)
  Add missing icon
* [PR-438](https://github.com/itk-dev/hoeringsportal/pull/438)
  Improved search styling
* [PR-436](https://github.com/itk-dev/hoeringsportal/pull/436)
  Improved search
* [PR-439](https://github.com/itk-dev/hoeringsportal/pull/439)
  Updated tasks and map page fixture.
* [PR-437](https://github.com/itk-dev/hoeringsportal/pull/437)
  Cleaned up API and added caching
* [PR-435](https://github.com/itk-dev/hoeringsportal/pull/435)
  Add usable config values for oidc
  Update OIDC documentation
  Rename editor user in group "administrator" to admin user
* [PR-434](https://github.com/itk-dev/hoeringsportal/pull/434)
  Accessibility stuff:
  Font sizes to rem instead of pixels
  Add name to image for screen readers
  Change h5's to h4
  Add label to search icon
* [PR-433](https://github.com/itk-dev/hoeringsportal/pull/433)
  Upgrade node from 18 to 22
* [PR-432](https://github.com/itk-dev/hoeringsportal/pull/432)
  Replace `yarn` with `npm`
  Replace eslint with prettier
  Lint with prettier
  Add audit to actions
* [PR-430](https://github.com/itk-dev/hoeringsportal/pull/430)
  Add build assets to taskfile
* [PR-431](https://github.com/itk-dev/hoeringsportal/pull/431)
  Avoid navbar jumping
* [PR-429](https://github.com/itk-dev/hoeringsportal/pull/429)
  Removed outdated (and unused) API endpoints. Cleaned up.
* [PR-427](https://github.com/itk-dev/hoeringsportal/pull/427)
  Updated docker compose setup. Updated composer packages.
* [PR-425](https://github.com/itk-dev/hoeringsportal/pull/425)
  Publication dates
* [PR-424](https://github.com/itk-dev/hoeringsportal/pull/424)
  2945: Cleaned up form templates. Applied security updates.

## [4.7.3] - 2025-03-14

* [PR-470](https://github.com/itk-dev/hoeringsportal/pull/470)
  Fixed citizen proposal form caching issue

## [4.7.2] - 2025-03-12

* [PR-465](https://github.com/itk-dev/hoeringsportal/pull/465)
  * Handled inactive citizen proposals
  * Disabled cache on citizen proposal support form

## [4.7.1] - 2025-03-12

* [PR-464](https://github.com/itk-dev/hoeringsportal/pull/464)
  Add labels to woodpecker workflow files for deploy to STG and PROD

## [4.7.0] - 2025-03-10

* [PR-455](https://github.com/itk-dev/hoeringsportal/pull/455)
  * Fixed bug in display of "on behalf of” on hearing reply details
  * Added "on behalf of” on hearing reply list
  * Corrected handling of ticket creation time
* [PR-454](https://github.com/itk-dev/hoeringsportal/pull/454)
  Update person name in Deskpro on email match

## [4.6.5] - 2025-03-05

* [PR-456](https://github.com/itk-dev/hoeringsportal/pull/456)
  3949: Made Clamav restart automatically

## [4.6.4] - 2025-02-24

* [PR-450](https://github.com/itk-dev/hoeringsportal/pull/450)
  Fixed styling of placeholders.

## [4.6.3] - 2025-02-20

* [PR-448](https://github.com/itk-dev/hoeringsportal/pull/448)
  3843: Security update

## [4.6.2] - 2025-01-30

* [PR-443](https://github.com/itk-dev/hoeringsportal/pull/443)
  Fixed hearing reply cleanup

## [4.6.1] - 2024-12-04

* Added automatic deployment

## [4.6.0] - 2024-11-11

* [PR-422](https://github.com/itk-dev/hoeringsportal/pull/422)
  Implement feedback on delete hearing tickets feature.
* [PR-421](https://github.com/itk-dev/hoeringsportal/pull/421)
  Security updates
* [PR-420](https://github.com/itk-dev/hoeringsportal/pull/420)
  1606: Made supporter name optional
* [PR-419](https://github.com/itk-dev/hoeringsportal/pull/419)
  Added Drush command to delete hearing replies
* [PR-418](https://github.com/itk-dev/hoeringsportal/pull/418)
  Add message when hearing replies are deleted
* [PR-417](https://github.com/itk-dev/hoeringsportal/pull/417)
  Added more test setup stuff

## [4.5.1] - 2024-09-06

* [PR-416](https://github.com/itk-dev/hoeringsportal/pull/416)
  Increase nginx max body size

## [4.5.0] - 2024-08-19

* [PR-412](https://github.com/itk-dev/hoeringsportal/pull/412)
  * Upgrade drupal core 10.2.7 and contrib modules
  * Disable migrate_subject_data module
  * Remove deprecated webmozart/path-util package
* [PR-411](https://github.com/itk-dev/hoeringsportal/pull/411)
  Fix paragraph spacing
* [PR-409](https://github.com/itk-dev/hoeringsportal/pull/409)
  Enabled and configured log_stdout
* [PR-410](https://github.com/itk-dev/hoeringsportal/pull/410)
  Added ClamAv module and docker containers to run it

## [4.4.1] - 2024-08-05

* [PR-413](https://github.com/itk-dev/hoeringsportal/pull/413)
  Removed `.placeholder` markup

## [4.4.0] - 2024-05-14

* [PR-407](https://github.com/itk-dev/hoeringsportal/pull/407)
  Fix fontawesome issues
* [PR-406](https://github.com/itk-dev/hoeringsportal/pull/406)
  Infobox styling
* [PR-405](https://github.com/itk-dev/hoeringsportal/pull/405)
  Add paragraph for files
* [PR-404](https://github.com/itk-dev/hoeringsportal/pull/404)
  UI fixes after project release

## [4.3.0] - 2024-04-29

* [PR-395](https://github.com/itk-dev/hoeringsportal/pull/395)
  Project fixtures
* [PR-398](https://github.com/itk-dev/hoeringsportal/pull/398)
  Added Deskpro test data
* [pr-399](https://github.com/itk-dev/hoeringsportal/pull/399)
  * Add content type Project subpage
  * Update paragraphs for projects
  * Add list view for project
* [pr-394](https://github.com/itk-dev/hoeringsportal/pull/394)
  Add content type Project page

## [4.2.2] - 2024-04-10

* [PR-392](https://github.com/itk-dev/hoeringsportal/pull/392)
  1152: Fixed rendering of headers

## [4.2.1] - 2024-04-04

* [pr-390](https://github.com/itk-dev/hoeringsportal/pull/390)
  Fix logout and newsletter banner

## [4.2.0] - 2024-04-04

* [pr-386](https://github.com/itk-dev/hoeringsportal/pull/386)
  Design fixes:
  * Main nav visuals
  * Search remove repeated icons
  * Make search available on mobile
  * Mobile nav tweaks
  * Upgrade to Bootstrap v5
  * Add and apply twig coding standards [pr-388]
  * Upgrade all frontend dependencies [pr-387]

## [4.1.1] - 2024-03-21

* [pr-385](https://github.com/itk-dev/hoeringsportal/pull/385)
  Fixed initialization error

## [4.1.0] - 2024-03-11

* [PR-383](https://github.com/itk-dev/hoeringsportal/pull/383)
  Added check for numbers in person name
* [PR-379](https://github.com/itk-dev/hoeringsportal/pull/379)
  Disabled eDoc casefile ID field on new hearings
* [PR-378](https://github.com/itk-dev/hoeringsportal/pull/378)
  New main menu, new search.

## [4.0.1] - 2024-01-31

* [PR-382](https://github.com/itk-dev/hoeringsportal/pull/382)
  Updated custom Drush commands to work with Drush 12.

## [4.0.0] - 2024-01-24

* [PR-375](https://github.com/itk-dev/hoeringsportal/pull/375)
  Updated to Drupal 10
* [PR-343](https://github.com/itk-dev/hoeringsportal/pull/343)
  Make custom modules and themes pass code analysis and compatible with d10
  Update contrib modules (Major versions):
  * better_exposed_filters
  * captcha
  * color_field
  * openid_connect
  * search_autocomplete
  * toolbar_visibility
  * twig_tweak
  * viewsreference

## [3.6.0] - 2023-12-20

* [PR-376](https://github.com/itk-dev/hoeringsportal/pull/376)
  Added GIS map token

## [3.5.4] -2023-11-10

* [PR-367](https://github.com/itk-dev/hoeringsportal/pull/367)
  Added and used Editor Advanced link

## [3.5.3] - 2023-11-08

* [PR-370](https://github.com/itk-dev/hoeringsportal/pull/370)
  Add additional fixtures
* [PR-374](https://github.com/itk-dev/hoeringsportal/pull/374)
  Fix hidden mobile filters
* [PR-367](https://github.com/itk-dev/hoeringsportal/pull/367)
  Added and used Editor Advanced link

## [3.5.2] - 2023-11-07

* [PR-372](https://github.com/itk-dev/hoeringsportal/pull/372)
  Limited text formats on content
* [PR-371](https://github.com/itk-dev/hoeringsportal/pull/371)
  Cleaned up archiving of citizen proposals

## [3.5.1] - 2023-09-01

## [3.5.0] - 2023-08-30

* [PR-363](https://github.com/itk-dev/hoeringsportal/pull/363)
  Fixed issue with storing names containing non-ascii characters
* [PR-364](https://github.com/itk-dev/hoeringsportal/pull/364)
  Fixed sorting of citizen proposals
* [PR-365](https://github.com/itk-dev/hoeringsportal/pull/365)
  Fixed use of private temp store

## [3.4.0] - 2023-08-29

* [PR-361](https://github.com/itk-dev/hoeringsportal/pull/361)
  Added cancel proposal redirect URL
* [PR-360](https://github.com/itk-dev/hoeringsportal/pull/360)
  Cleaned up display of checkboxes
* [PR-359](https://github.com/itk-dev/hoeringsportal/pull/359)
  Generalized handling of form surveys. Added survey to support form
* [PR-358](https://github.com/itk-dev/hoeringsportal/pull/358)
  Fixed display of description and counter

## [3.3.0] - 2023-08-25

* [PR-355](https://github.com/itk-dev/hoeringsportal/pull/355)
  Added citizen access check.
* [PR-356](https://github.com/itk-dev/hoeringsportal/pull/356)
  Miscellaneous fixes

## [3.2.0] - 2023-08-23

* [PR-353](https://github.com/itk-dev/hoeringsportal/pull/353)
  Added “Allow email” checkboxes
* [PR-351](https://github.com/itk-dev/hoeringsportal/pull/351)
  Added and used citizen proposal text format
* [PR-350](https://github.com/itk-dev/hoeringsportal/pull/350)
  Added superfluous support proposal button
* [PR-347](https://github.com/itk-dev/hoeringsportal/pull/347)
  Added citizen proposal survey
* [PR-342](https://github.com/itk-dev/hoeringsportal/pull/342)
  Added email and storage consent checkbox on citizen proposal support form.
  Added supporters view.
* [PR-346](https://github.com/itk-dev/hoeringsportal/pull/346)
  Made filter and sort labels visually hidden
* [PR-344](https://github.com/itk-dev/hoeringsportal/pull/344)
  Hid changed date on static page
* [PR-345](https://github.com/itk-dev/hoeringsportal/pull/345)
  Added support redirect URL
* [PR-341](https://github.com/itk-dev/hoeringsportal/pull/341)
  Removed superfluous support proposal button
* [PR-340](https://github.com/itk-dev/hoeringsportal/pull/340)
  Fixed proposal progress bar display
* [PR-337](https://github.com/itk-dev/hoeringsportal/pull/337)
  Updated drupal core 9.5.10 and contrib modules
* [PR-332](https://github.com/itk-dev/hoeringsportal/pull/332)
  Added data storage consent checkbox on citizen proposal form
* [PR-333](https://github.com/itk-dev/hoeringsportal/pull/333)
  Removed email from citizen proposal support form
* [PR-335](https://github.com/itk-dev/hoeringsportal/pull/335)
  Hid “Author email display” from display
* [PR-334](https://github.com/itk-dev/hoeringsportal/pull/334)
  Sent notification mails on citizen proposal creation and publication
* [PR-336](https://github.com/itk-dev/hoeringsportal/pull/336)
  De-authenticated citizens after creating or supporting proposals

## [3.1.0] - 2023-08-04

* [PR-331](https://github.com/itk-dev/hoeringsportal/pull/331)
  Bumped `itk-dev/openid-connect` version
* Add node type citizen proposal and fixtures
* Added form for citizens to add proposal
* Added form for supporting proposal
* Added OpenID Connect authentication for citizens
* Added citizen authentication on support proposal form
* Added archiving of citizen proposals

## [3.0.2] - 2023-06-28

* Allow uploading huge files
  [PR-322](https://github.com/itk-dev/hoeringsportal/pull/322)

## [3.0.1] - 2023-06-28

* Applied patch
  <https://www.drupal.org/project/drupal/issues/3222107#comment-15048236> to
  make media stuff work
  [PR-316](https://github.com/itk-dev/hoeringsportal/pull/316)

## [3.0.0] - 2023-06-27

* Upgrade to Drupal 9.5
* Added public meeting content type
* syncronize public meeting dates with [pretix](https://pretix.eu)
* Change backend theme to Claro
* Add fixtures
* Update readme
* Fixed pretix data bug

## [1.4.3]

Updated drupal core 8.6.16

## [1.0.0]

Initial release

[Unreleased]: https://github.com/itk-dev/hoeringsportal/compare/4.18.6...HEAD
[4.18.6]: https://github.com/itk-dev/hoeringsportal/compare/4.18.5...4.18.6
[4.18.5]: https://github.com/itk-dev/hoeringsportal/compare/4.18.4...4.18.5
[4.18.4]: https://github.com/itk-dev/hoeringsportal/compare/4.18.3...4.18.4
[4.17.9]: https://github.com/itk-dev/hoeringsportal/compare/4.17.8...4.17.9
[4.17.7]: https://github.com/itk-dev/hoeringsportal/compare/4.17.5...4.17.7
[4.17.5]: https://github.com/itk-dev/hoeringsportal/compare/4.17.4...4.17.5
[4.17.4]: https://github.com/itk-dev/hoeringsportal/compare/4.17.3...4.17.4
[4.17.3]: https://github.com/itk-dev/hoeringsportal/compare/4.17.2...4.17.3
[4.17.2]: https://github.com/itk-dev/hoeringsportal/compare/4.17.1...4.17.2
[4.17.1]: https://github.com/itk-dev/hoeringsportal/compare/4.17.0...4.17.1
[4.17.0]: https://github.com/itk-dev/hoeringsportal/compare/4.16.10...4.17.0
[4.16.10]: https://github.com/itk-dev/hoeringsportal/compare/4.16.9...4.16.10
[4.16.9]: https://github.com/itk-dev/hoeringsportal/compare/4.16.8...4.16.9
[4.16.8]: https://github.com/itk-dev/hoeringsportal/compare/4.16.4...4.16.8
[4.16.4]: https://github.com/itk-dev/hoeringsportal/compare/4.16.3...4.16.4
[4.16.3]: https://github.com/itk-dev/hoeringsportal/compare/4.16.2...4.16.3
[4.16.2]: https://github.com/itk-dev/hoeringsportal/compare/4.16.1...4.16.2
[4.16.1]: https://github.com/itk-dev/hoeringsportal/compare/4.16.0...4.16.1
[4.16.0]: https://github.com/itk-dev/hoeringsportal/compare/4.15.2...4.16.0
[4.15.2]: https://github.com/itk-dev/hoeringsportal/compare/4.15.1...4.15.2
[4.15.1]: https://github.com/itk-dev/hoeringsportal/compare/4.15.0...4.15.1
[4.15.0]: https://github.com/itk-dev/hoeringsportal/compare/4.14.7...4.15.0
[4.14.7]: https://github.com/itk-dev/hoeringsportal/compare/4.14.6...4.14.7
[4.14.6]: https://github.com/itk-dev/hoeringsportal/compare/4.14.5...4.14.6
[4.14.5]: https://github.com/itk-dev/hoeringsportal/compare/4.14.4...4.14.5
[4.14.4]: https://github.com/itk-dev/hoeringsportal/compare/4.14.3...4.14.4
[4.14.3]: https://github.com/itk-dev/hoeringsportal/compare/4.14.2...4.14.3
[4.14.2]: https://github.com/itk-dev/hoeringsportal/compare/4.14.1...4.14.2
[4.14.1]: https://github.com/itk-dev/hoeringsportal/compare/4.14.0...4.14.1
[4.14.0]: https://github.com/itk-dev/hoeringsportal/compare/4.13.2...4.14.0
[4.13.2]: https://github.com/itk-dev/hoeringsportal/compare/4.13.1...4.13.2
[4.13.1]: https://github.com/itk-dev/hoeringsportal/compare/4.13.0...4.13.1
[4.13.0]: https://github.com/itk-dev/hoeringsportal/compare/4.12.0...4.13.0
[4.12.0]: https://github.com/itk-dev/hoeringsportal/compare/4.11.1...4.12.0
[4.11.1]: https://github.com/itk-dev/hoeringsportal/compare/4.11.0...4.11.1
[4.11.0]: https://github.com/itk-dev/hoeringsportal/compare/4.10.3...4.11.0
[4.10.3]: https://github.com/itk-dev/hoeringsportal/compare/4.10.2...4.10.3
[4.10.2]: https://github.com/itk-dev/hoeringsportal/compare/4.10.1...4.10.2
[4.10.1]: https://github.com/itk-dev/hoeringsportal/compare/4.10.0...4.10.1
[4.10.0]: https://github.com/itk-dev/hoeringsportal/compare/4.9.3...4.10.0
[4.9.3]: https://github.com/itk-dev/hoeringsportal/compare/4.9.2...4.9.3
[4.9.2]: https://github.com/itk-dev/hoeringsportal/compare/4.9.1...4.9.2
[4.9.1]: https://github.com/itk-dev/hoeringsportal/compare/4.9.0...4.9.1
[4.9.0]: https://github.com/itk-dev/hoeringsportal/compare/4.8.5...4.9.0
[4.8.5]: https://github.com/itk-dev/hoeringsportal/compare/4.8.4...4.8.5
[4.8.4]: https://github.com/itk-dev/hoeringsportal/compare/4.8.3...4.8.4
[4.8.3]: https://github.com/itk-dev/hoeringsportal/compare/4.8.2...4.8.3
[4.8.2]: https://github.com/itk-dev/hoeringsportal/compare/4.8.1...4.8.2
[4.8.1]: https://github.com/itk-dev/hoeringsportal/compare/4.8.0...4.8.1
[4.8.0]: https://github.com/itk-dev/hoeringsportal/compare/4.7.3...4.8.0
[4.7.3]: https://github.com/itk-dev/hoeringsportal/compare/4.7.2...4.7.3
[4.7.2]: https://github.com/itk-dev/hoeringsportal/compare/4.7.1...4.7.2
[4.7.1]: https://github.com/itk-dev/hoeringsportal/compare/4.7.0...4.7.1
[4.7.0]: https://github.com/itk-dev/hoeringsportal/compare/4.6.5...4.7.0
[4.6.5]: https://github.com/itk-dev/hoeringsportal/compare/4.6.4...4.6.5
[4.6.4]: https://github.com/itk-dev/hoeringsportal/compare/4.6.3...4.6.4
[4.6.3]: https://github.com/itk-dev/hoeringsportal/compare/4.6.2...4.6.3
[4.6.2]: https://github.com/itk-dev/hoeringsportal/compare/4.6.1...4.6.2
[4.6.1]: https://github.com/itk-dev/hoeringsportal/compare/4.6.0...4.6.1
[4.6.0]: https://github.com/itk-dev/hoeringsportal/compare/4.5.1...4.6.0
[4.5.1]: https://github.com/itk-dev/hoeringsportal/compare/4.5.0...4.5.1
[4.5.0]: https://github.com/itk-dev/hoeringsportal/compare/4.4.1...4.5.0
[4.4.1]: https://github.com/itk-dev/hoeringsportal/compare/4.4.0...4.4.1
[4.4.0]: https://github.com/itk-dev/hoeringsportal/compare/4.3.0...4.4.0
[4.3.0]: https://github.com/itk-dev/hoeringsportal/compare/4.2.2...4.3.0
[4.2.2]: https://github.com/itk-dev/hoeringsportal/compare/4.2.1...4.2.2
[4.2.1]: https://github.com/itk-dev/hoeringsportal/compare/4.2.0...4.2.1
[4.2.0]: https://github.com/itk-dev/hoeringsportal/compare/4.1.1...4.2.0
[4.1.1]: https://github.com/itk-dev/hoeringsportal/compare/4.1.0...4.1.1
[4.1.0]: https://github.com/itk-dev/hoeringsportal/compare/4.0.1...4.1.0
[4.0.1]: https://github.com/itk-dev/hoeringsportal/compare/4.0.0...4.0.1
[4.0.0]: https://github.com/itk-dev/hoeringsportal/compare/3.6.0...4.0.0
[3.6.0]: https://github.com/itk-dev/hoeringsportal/compare/3.5.3...3.6.0
[3.5.3]: https://github.com/itk-dev/hoeringsportal/compare/3.5.2...3.5.3
[3.5.2]: https://github.com/itk-dev/hoeringsportal/compare/3.5.1...3.5.2
[3.5.1]: https://github.com/itk-dev/hoeringsportal/compare/3.5.0...3.5.1
[3.5.0]: https://github.com/itk-dev/hoeringsportal/compare/3.4.0...3.5.0
[3.4.0]: https://github.com/itk-dev/hoeringsportal/compare/3.3.0...3.4.0
[3.3.0]: https://github.com/itk-dev/hoeringsportal/compare/3.2.0...3.3.0
[3.2.0]: https://github.com/itk-dev/hoeringsportal/compare/3.1.0...3.2.0
[3.1.0]: https://github.com/itk-dev/hoeringsportal/compare/3.0.2...3.1.0
[3.0.2]: https://github.com/itk-dev/hoeringsportal/compare/3.0.1...3.0.2
[3.0.1]: https://github.com/itk-dev/hoeringsportal/compare/3.0.0...3.0.1
[3.0.0]: https://github.com/itk-dev/hoeringsportal/compare/1.4.3...3.0.0
[1.4.3]: https://github.com/itk-dev/hoeringsportal/compare/1.0.0...1.4.3
[1.0.0]: https://github.com/itk-dev/hoeringsportal/releases/tag/1.0.0
