# TODO — iRest for GLPI

**Nothing is deleted: tick it, with the date and the proof.** Each open line
carries a priority right after the box: `- [ ] [P1] …`.

- **P0**: risk of loss or security issue, or immediate blocker;
- **P1**: decision or work that unblocks others;
- **P2**: debt, quality, tooling;
- **P3**: watch, comfort, ideas.

A line waiting for the decision-maker also carries "(decision-maker)".

Guide: `PILOTAGE.md`. Light decisions: `irest-glpi:REF-0001` (hub). Trials:
test register `irest-glpi:REF-0002` (hub), never this file
(local:STD-0010; local:STD-0002, G8).

---

## Priority order

No open P0.

- P1 — Retrospective (socle:FLOW-0008), then gate (socle:FLOW-0007, PORTES)
- P1 — Release version 1.3.0 (commit `3a04788`)

## Current development

Nothing below is done; everything is done on approval.

- [ ] [P1] (decision-maker) Release version 1.3.0 (commit `3a04788`, tab
      "Affair" of the projects and state "Annulé"): date of the
      `CHANGELOG.md` section "[Unreleased] - 1.3.0", tag `v1.3.0` and push;
      the release workflow builds the archive that `irest.xml` already
      points to
- [ ] [P2] (decision-maker) Affairs of quoted services in push mode: the
      tab "Affair" works in read mode only (decision of 2026-12-16, as for
      the Dolibarr companion); showing them in push mode needs i-REST to
      write a document per affair
- [ ] [P3] Report the entries of `.claude/notes/documentation-utilisateur.md`
      into the user documentation, on the decision-maker's request
      (local:STD-0002, G9)

## Hub connection

Space `irest-glpi`, root `projets/irest-glpi`, corpus in the hub (J-001).
Hub: `../codex-fondations`. Entry report: hub `TODO.md`, section
"Raccordement de iRest for GLPI" (closed when this file was written,
2026-12-16). Former context archived as
`#Archives/glpi-plugin-irest-contexte.2026-12-16.md`.

- [ ] [P1] Run the retrospective (socle:FLOW-0008) on the code, the git
      history (10 commits from 2026-10-31, tags `v1.1.0`, `v1.2.0` and
      `v1.2.1`), the `CHANGELOG.md` and `README.md`, the notes in
      `.claude/notes/` and the archived context
      (`#Archives/glpi-plugin-irest-contexte.2026-12-16.md`,
      `#Archives/glpi-plugin-irest-CLAUDE.2026-11-22.md`), and the
      decisions recorded on the i-REST side (irest:ADR-0007,
      irest:REF-0001, i-REST notes); it rebuilds the project manifest and
      the ADR "Technical environment", with a coverage matrix
- [ ] [P1] (decision-maker) Audience, real stage of the project
      (socle:FLOW-0006) and central bet: instructed by the retrospective,
      settled by the decision-maker
- [x] [P1] Activate the test register (local:STD-0010, T2): register
      irest-glpi:REF-0002, test data irest-glpi:REF-0003, line in
      `PILOTAGE.md`, section 11, initial inventory. Done on 2026-12-16
      (irest-glpi:REF-0001, J-003)

## Trials to do (version 1.3.0, commit `3a04788`)

Kept as written on 2026-12-16 (commit `9bece72`), before the plugin was
connected to the hub. Each trial moved to the test register on 2026-12-16,
state "Proposé" (irest-glpi:REF-0002).

Instance: GlpiDev, with the development i-REST and its workflow of quoted
services active on the GlpiDev and DoliDev connections.

- [x] After the update of the plugin to 1.3.0, the project state "Annulé"
      exists (Setup > Dropdowns > Project states), finished, grey; a second
      update does not create a second one; an existing state "Annulé" is
      left as it is. Moved to the register: R-001, R-002
- [x] Tab "Affair" of a project created by the workflow (standard
      interface): customer, documents of the affair, state of the invoice,
      one row per quote line (planned, spent, overrun, billed again,
      supplements), the row "Divers", the totals; the figures match the time
      entered in the project tasks. Moved to the register: R-003
- [x] A line removed from the quote shows "(line removed)" and is greyed.
      Moved to the register: R-004
- [x] Tab "Affair" of a project that is not the one of an affair: the
      message "This project is not the one of an affair of quoted services
      in i-REST." Moved to the register: R-005
- [x] In mode push (Setup > General, tab iRest), the tab says the affairs
      are shown in mode read only. Moved to the register: R-006
- [x] i-REST cannot reach GLPI: the warning "i-REST could not read the time
      spent in GLPI" and the planned time only. Moved to the register:
      R-007
- [x] Self-service profile (simplified interface): no tab "Affair". Moved
      to the register: R-008
- [x] Opinion: are the column headers and the help text clear to a
      technician? Moved to the register: R-009
