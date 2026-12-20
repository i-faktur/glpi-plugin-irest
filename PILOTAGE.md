# Pilotage of glpi-plugin-irest

**This document is the operating guide of this project.** It is written for
an agent, or for a human taking over the work, and must be enough to run the
repository without asking questions. If information is missing, this is the
file to complete. In case of conflict, the Codex governance prevails, and
this is the file to correct.

---

## 1. This repository in five lines

Dolibarr for GLPI (i-REST) is a GLPI plugin by I-Motion SARL, its authors: there is no
upstream to follow. It is the GLPI companion of i-REST (irest:ADR-0007): it
shows what i-REST computes (banks of hours, and since 1.3.0 the affairs of
quoted services) and creates what i-REST declares (prerequisites, and since
1.2.0 the profile, API user and API client i-REST needs); it holds no
business rule. Two modes, chosen in the configuration (value `mode` of the
context `plugin:irest`): **read** (the plugin calls the API of i-REST with a
key) or **push** (i-REST writes its documents through the REST API of GLPI).
Plugin key `irest`, namespace `GlpiPlugin\Irest`, own prefix `IM_RST`. The
code lives in this repository; its governance corpus lives in the
`irest-glpi` space of the Codex hub (mode "corpus in the hub",
irest-glpi:REF-0001, J-001).

Golden rule: **every business rule stays in i-REST**; the plugin only shows
what i-REST computes and creates the kinds of elements i-REST declares
(group, profile, rights, API user, API client, project state).

## 2. The pillars

| File | Role |
|---|---|
| `README.md` | Public presentation: requirements, versions, installation |
| `CHANGELOG.md` | Written memory: what changed, when, why |
| `TODO.md` | What remains to be done, per socle:STD-0005 |
| `PILOTAGE.md` | This document |
| Corpus | `irest-glpi` space of the hub, root `projets/irest-glpi` (in French) |
| `.claude/CLAUDE.md` | Local agent entry point (not versioned): a pointer to this file and to local:STD-0002, nothing else |

## 3. Where things live

| What | Where |
|---|---|
| Plugin code | this repository, branch `main` |
| Remote | `git@github.com:i-faktur/glpi-plugin-irest.git` (public since 2026-11-21) |
| Releases | tag `v<version>`; `.github/workflows/release.yml` builds `glpi-irest-<version>.tar.bz2` and its SHA-256 (`.github/scripts/build-release.sh`); `irest.xml` lists the versions for the GLPI marketplace format |
| Install folder in GLPI | `plugins/irest` (folder name `irest` imposed by the key) |
| Working clone on im-dev | `/volume1/web/glpi-plugin-irest` (local development) |
| Test instance | GlpiDev (`http://glpidev.i-motion.syno`, GLPI 12.0.0), link `/volume1/dev-data/GlpiDev/plugins/irest` (not in git); connection 2 of the development i-REST, API user `irest-API`, profile "i-REST API" |
| i-REST side | `i-faktur/i-REST` (`/volume1/web/i-REST`), space `irest` of the hub |
| Other companion | `i-faktur/Module-iREST` (`/volume1/web/Module-iREST`), space `irest-dolibarr` of the hub |
| Agent notes (not versioned) | `.claude/notes/`: user documentation changes, rules review of 2026-11-22. The former context is archived as `#Archives/glpi-plugin-irest-contexte.2026-12-16.md` |
| Codex hub | `../codex-fondations` (`/volume1/web/codex-fondations` on im-dev) |

Documents of record, by identifier:

| What | Identifier |
|---|---|
| Decision log | `irest-glpi:REF-0001` |
| Test register | `irest-glpi:REF-0002` |
| Test data | `irest-glpi:REF-0003` |
| Companion applications of i-REST | `irest:ADR-0007` |
| Quoted services (tab "Affair", state "Annulé") | `irest:SPEC-0013` |
| Naming charter | `local:STD-0001` |
| GLPI plugin development rules | `local:STD-0006` |
| Test register rules | `local:STD-0010` |
| Requests to the SellYourSaas and i-Faktur environment | `local:STD-0008` |
| General agent rules | `local:STD-0002` |

Cite an identifier, never a path: the identifier is immutable.

Environments running the plugin:

| Environment | Agent may modify |
|---|---|
| GlpiDev (im-dev, development) | on approval |
| Any GLPI of I-Motion.cloud (`helpdesk.i-motion.cloud`, SellYourSaas), if the plugin is installed there | **never** (local:STD-0002, G7) |

## 4. The gate

`verifier.json`, at the root of this repository, is run by the hub:

    python ../codex-fondations/outils/verifier.py --racine .

Two required steps (socle:STD-0004, E1, E2 and E5):

- `codex_lint`, the lint of the whole hub corpus: it fails closed without
  the hub, and an error in any space of the hub turns it red;
- `php_syntax`, `php -l` on every PHP file, tracked or new, with the `php`
  of the PATH (`.github/scripts/lint-php.sh`); the release workflow runs
  the same check under PHP 8.2, 8.3 and 8.4.

No unit tests, automated end-to-end run nor anti-drift test of
operability yet (E3, E4, E8): debts in `TODO.md` (irest-glpi:REF-0001,
J-014). Check the class hierarchy without starting GLPI: load
`GlpiDev/vendor/autoload.php`, define `PLUGIN_IREST_VERSION`, then the
files of `src/`.

## 5. Opening a session

Follow socle:FLOW-0003, ENTRY state; this file does not repeat it. In
addition: check the current branch and any uncommitted change left by
another session.

## 6. Closing a session

Follow socle:FLOW-0003, CLOSING and REPORT states: a SESSION document in the
`irest-glpi` space of the hub, then commit per section 9.

## 7. What requires human approval

Only the decision-maker signs (socle:ADR-0007). An agent never decides alone:

- the **signature** of any document (DRAFT or REVIEW to VALIDATED);
- any **commit** or **push**, and any **tag** or release
  (local:STD-0002, G8);
- any **change on a server** (section 3), and never in production
  I-Motion.cloud;
- any **renaming of an exposed identifier** (plugin key, right name,
  configuration value, table, class used by the REST API of GLPI, document
  key);
- any change of the **contract** with i-REST (API of i-REST read by
  `Client`, documents written by i-REST in push mode, installation
  manifest): both sides move together;
- a **deletion** outside its working folder (archive instead, in
  `#Archives`);
- a **write to another repository** (i-REST, Module-iREST, the hub);
- a **persistent configuration** or a **hook**, one at a time.

**When in doubt: propose without applying**, and write it in `TODO.md` with
"(decision-maker)".

## 8. Resources shared with the human

| Resource | Lock | Free slots |
|---|---|---|
| GlpiDev | none declared | to be declared by the decision-maker |

## 9. Commit delegation

| Repository | Who commits | Who merges | Working branch |
|---|---|---|---|
| this repository | the agent, on explicit approval for each commit | the decision-maker | `main` |
| hub (`irest-glpi` space) | the agent, on explicit approval | the decision-maker | `main` |

Git runs on the NAS only, over SSH with the im-dev key, never through `Y:`
nor with an agent-forwarded SSH key (local:STD-0002, G6). Several sessions
may work here: stage file by file, never `git add -A`.

This right does not include deciding the design: a permitted commit
authorises neither an architecture nor an undecided choice.

## 10. This repository and the others

| What is read elsewhere | From whom | What others read here |
|---|---|---|
| Status, banks of hours, prerequisites, affairs (`/api/v1/`, read mode) | i-REST | — |
| Installation manifest (`install/manifest.json`, regenerated by i-REST) | i-REST | — |
| — | — | i-REST writes and reads `GlpiPlugin\Irest\Document` through the REST API of GLPI (push mode) |
| GLPI core objects (entities, groups, profiles, rights, users, API clients, projects, project states) | GLPI 11 and 12 | — |

A server need raised by this code (package, PHP setting, cron) is recorded
in the hub list `REMONTEES.md` when it appears (local:STD-0008).

## 11. Project conventions

- **Language: everything produced in this repository is in English** —
  code, comments, docblocks, hard-coded messages, commit messages,
  `README.md`, `CHANGELOG.md`, `PILOTAGE.md`, `TODO.md`, file names
  (irest-glpi:REF-0001, J-002; default rule of local:STD-0002, G3).
  Translation values in `locales/fr_FR.po`, `en_GB.po` and `de_DE.po` are
  in their own language. The hub corpus stays in French; exchanges with the
  agent stay in French.
- **Languages of the project**: no "Languages:" line, so the default set of
  local:STD-0002, G3 applies, brick by brick; French is the source language.
  The plugin's translation files (`locales/*.po`) cover that set.
- Targets: GLPI 11 and 12, PHP 8.2 or later; HTTP calls to i-REST through
  the Guzzle client of GLPI.
- Naming: imposed names stay (key `irest`, `plugin_*_irest`, rights
  `plugin_irest_*`, context `plugin:irest`, translation domain `irest`,
  namespace `GlpiPlugin\Irest`, table `glpi_plugin_irest_documents`); own
  symbols use the **`IM_RST`** prefix (CSS `im-rst-…`) (local:STD-0001).
- Licence: GPL v3 or later (`LICENSE`).
- GLPI rules: local:STD-0006, applied without being asked
  (local:STD-0002, G9).
- Translations: `locales/*.po` are the sources; compile the `.mo` files
  after each change and keep the `#, php-format` markers. The NAS has no
  `msgfmt`: compile with a short Python script, or `msgfmt` on the PC.
- Line endings: LF (`.gitattributes`, `* text=auto eol=lf`).
- User documentation: every user-visible change adds an entry to
  `.claude/notes/documentation-utilisateur.md` (local:STD-0002, G9).
- Test register: activated on 2026-12-16 (local:STD-0010): register
  irest-glpi:REF-0002, test data irest-glpi:REF-0003; no test plan yet. A
  trial still to do goes to the register and blocks neither a commit nor
  the next step (local:STD-0002, G8).
- Feature sheets: activated on 2026-12-20 (local:STD-0012, F2), on the
  request of the decision-maker ("activate, for all active projects, the
  documentation and the test data", 2026-12-20); sheets irest-glpi:REF-0004,
  one per feature of `glpi/irest`, user documentation irest-glpi:REF-0005
  (taken over from the site). Every user-visible change adds a proposed
  notice to the sheet of its feature, no longer an entry to
  `.claude/notes/documentation-utilisateur.md`, whose open entries were
  taken over as notices on 2026-12-20 (local:STD-0014, RD2; local:STD-0012,
  F7).

## 12. Known pitfalls

- Synology ACLs: `sed -i`, `perl -i`, `chmod` and the Edit tool of Claude
  Code drop them; edit a copy in the scratchpad, then `cat copy > file`
  (local:STD-0002, G6).
- Never run `bin/console` of GLPI as `tu_admin` nor as root
  (local:STD-0002, G6).
- `$rightname` is never redeclared in a class (typed `string` in GLPI 12,
  untyped in 11): the classes override the `can*()` methods instead.
- GLPI encrypts the values of `secured_configs` itself: `install()` writes
  only the missing values.
- `global $CFG_GLPI;` is required in `front/*.php` (GLPI includes them in a
  function).
- GLPI keeps in session, for the simplified interface, only the rights of
  `Profile::$helpdesk_rights`: `plugin_init_irest()` adds the right of the
  plugin.
- The installation gives the rights of the plugin to the profiles that may
  update the configuration of GLPI only. On 2026-11-22, the right "Data
  sent by i-REST" had to be ticked by hand on the profile "i-REST API" of
  GlpiDev, which does not; this profile does not see entity 0, hence the
  common documents written by i-REST in the entity of its session.
- Read the API session of GlpiDev from i-REST:
  `php84 bin/console irest:dev:glpi-probe 2 --raw getActiveProfile`.

## 13. The TODO

Rule: socle:STD-0005 — Task tracking.

## 14. Useful links

- Hub: `../codex-fondations`. Skills: `../codex-fondations/.claude/skills/`.
  They are not invocable from this repository: read the `SKILL.md` and follow
  it as a written procedure, or open the agent in the hub.
- Hub tools: `../codex-fondations/outils/`.

## Hub connection

- Space `irest-glpi`, root `projets/irest-glpi`, corpus in the hub
  (irest-glpi:REF-0001, J-001); interview and declaration on 2026-12-16.
  Separate from the space `irest` of the application (irest:REF-0001,
  J-003) and from the space `irest-dolibarr` of the other companion.
- Entry report: hub `TODO.md`, section "Raccordement de iRest for GLPI"
  (closed).
- Retrospective (socle:FLOW-0008) closed on 2026-12-16
  (irest-glpi:REPORT-0001); gate set up on 2026-12-16 (section 4,
  irest-glpi:REF-0001, J-014).
