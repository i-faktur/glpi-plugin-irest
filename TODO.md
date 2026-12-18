# TODO — Dolibarr for GLPI (i-REST)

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


## Current development

Nothing below is done; everything is done on approval.

- [x] [P1] (decision-maker) Release version 1.3.0 (commit `3a04788`, tab
      "Affair" of the projects and state "Annulé"): date of the
      `CHANGELOG.md` section "[Unreleased] - 1.3.0", tag `v1.3.0` and push;
      the release workflow builds the archive that `irest.xml` already
      points to. Done on 2026-12-16, on the decision-maker's order; trials
      R-001 to R-005 of the register still to run
- [ ] [P2] (decision-maker) Affairs of quoted services in push mode: the
      tab "Affair" works in read mode only (decision of 2026-12-16, as for
      the Dolibarr companion); showing them in push mode needs i-REST to
      write a document per affair
  - Decision-maker's answer (2026-12-18, hub dashboard): yes, go ahead
  - Next step, 2026-12-18: this changes the contract with i-REST on both sides
    (documents written in push mode, and for GLPI for Dolibarr a way back for
    the decisions on the overruns), so it needs a design first: an RFC in the
    irest space, proposed to the decision-maker before any code
  - Done 2026-12-18: irest:RFC-0004 and irest:ADR-0011 signed,
    irest-glpi:SPEC-0005 updated and signed; i-REST writes the documents
    (`424cdf9`); the tab reads `affairs-<entity>` in mode push, released in 1.4.0 on
    2026-12-18 on the decision-maker's order. Remaining: trials R-037 and R-038 of
    irest-glpi:REF-0002 in GlpiDev, mark the push part of SPEC-0005 done
    (decision-maker)
- [ ] [P3] Report the entries of `.claude/notes/documentation-utilisateur.md`
      into the user documentation, on the decision-maker's request
      (local:STD-0002, G9)

## Recipe campaign of the test plan 1.0.0 (irest-glpi:REPORT-0002, 2026-12-18)

The 28 "IA" points of irest-glpi:GUIDE-0001 1.0.0 run by the AI on GlpiDev,
validated by the decision-maker: 18 OK, 1 KO, 3 blocked (requalified by
R-039 to R-041 of irest-glpi:REF-0002), 6 not applicable.

- [ ] [P2] CTG-01 KO: an expired bank of hours (contract CT2610-0003, ended
      2026-11-02) is not greyed; `templates/hoursbanks_all.html.twig` greys
      a bank only when `bank.closed`. Grey an expired bank too, or decide
      that it stays as it is and correct the plan (decision-maker)
- [ ] [P2] The box "Effacer" under "Clé de l'API d'i-REST" has no effect:
      `_blank_api_key` is read nowhere and `Config::save()` keeps the key
      when the field is empty, so the key cannot be cleared from the screen
      (the campaign cleared it in the database)
- [ ] [P3] After "Vérifier" or "Sauvegarder" in the tab "iRest", GLPI goes
      back to the tab "Configuration générale" (CFG-05)
- [ ] [P3] Every save, even a refused one, also shows the result of a
      connection test (CFG-02)
- [ ] [P3] Tab "Affaire" when i-REST cannot read the time spent (AFF-06):
      "Passé (h)" shows 0.00 instead of an empty cell
- [ ] [P3] (decision-maker) Plan corrections found by the campaign: INS-02
      preamble "comme GlpiDev" is wrong (GlpiDev was set up by the plugin);
      PRE-01 expects "Créé : Groupe « … »", the page says "Créé : <name>";
      CTG-03 expects a menu entry "Contingents", the simplified interface
      shows "Plugins" > "Dolibarr for GLPI (i-REST)"

## Hub connection

Space `irest-glpi`, root `projets/irest-glpi`, corpus in the hub (J-001).
Hub: `../codex-fondations`. Entry report: hub `TODO.md`, section
"Raccordement de iRest for GLPI" (closed when this file was written,
2026-12-16). Former context archived as
`#Archives/glpi-plugin-irest-contexte.2026-12-16.md`.

- [x] [P1] Run the retrospective (socle:FLOW-0008) on the code, the git
      history (10 commits from 2026-10-31, tags `v1.1.0`, `v1.2.0` and
      `v1.2.1`), the `CHANGELOG.md` and `README.md`, the notes in
      `.claude/notes/` and the archived context
      (`#Archives/glpi-plugin-irest-contexte.2026-12-16.md`,
      `#Archives/glpi-plugin-irest-CLAUDE.2026-11-22.md`), and the
      decisions recorded on the i-REST side (irest:ADR-0007,
      irest:REF-0001, i-REST notes); it rebuilds the project manifest and
      the ADR "Technical environment", with a coverage matrix. Done on
      2026-12-16: irest-glpi:REPORT-0001 (367 lines, validated by the
      decision-maker), FOUND-0001 and ADR-0001 signed, SPEC-0001 to
      SPEC-0005 in draft
- [x] [P1] (decision-maker) Audience, real stage of the project
      (socle:FLOW-0006) and central bet: instructed by the retrospective,
      settled by the decision-maker. Done on 2026-12-16: questions Q1 to
      Q3 of irest-glpi:REPORT-0001, recorded in irest-glpi:FOUND-0001
- [x] [P1] Activate the test register (local:STD-0010, T2): register
      irest-glpi:REF-0002, test data irest-glpi:REF-0003, line in
      `PILOTAGE.md`, section 11, initial inventory. Done on 2026-12-16
      (irest-glpi:REF-0001, J-003)
- [x] [P1] Set up the gate (socle:FLOW-0007, PORTES) and close the
      connection. Done on 2026-12-16: `verifier.json` with `codex_lint`
      and `php_syntax`, tried on a true green and three false greens; E3,
      E4 and E8 raised as debts below; connection closed, stage VIVANT
      (irest-glpi:REF-0001, J-014; irest-glpi:SESSION-0001)
- [ ] Enable the feature sheets (local:STD-0012, F2): create the registers
  and run the initial inventory; requested by the decision-maker from
  the hub dashboard on 2026-12-18.

## Gate debts

Requirements of socle:STD-0004 that apply to a plugin in service and that
the gate does not run yet; raised as debts by the decision-maker on
2026-12-16 (irest-glpi:REF-0001, J-014). Until then, trials go through the
test register irest-glpi:REF-0002.

- [x] [P2] [DETTE] (decision-maker) E3: unit tests of the classes without GLPI
      state (`HoursBanks` sort and filters, `Prerequisites` states,
      `Installer::expectedRights()`), with a step `tests_unitaires` in
      `verifier.json` — done 2026-12-18: recorded in the test register
      (irest-glpi:REF-0002, R-034; hub `800bb0a`)
  - Decision-maker's answer (2026-12-18, hub dashboard): record it in the test register
- [x] [P2] [DETTE] (decision-maker) E4: an automated end-to-end run (smoke)
      against GlpiDev, with a step `e2e` in `verifier.json` — done 2026-12-18:
      recorded in the test register (irest-glpi:REF-0002, R-035; hub
      `800bb0a`)
  - Decision-maker's answer (2026-12-18, hub dashboard): record it in the test register
- [x] [P2] [DETTE] (decision-maker) E8: anti-drift test of operability: every
      state shown to a user also reachable by the console
      `plugins:irest:install --format=json` or `irest.log`, checked by a test
      — done 2026-12-18: recorded in the test register (irest-glpi:REF-0002,
      R-036; hub `800bb0a`)
  - Decision-maker's answer (2026-12-18, hub dashboard): record it in the test register

## Questions of the retrospective

Open questions of irest-glpi:REPORT-0001 (2026-12-16), each with the
default the agent proposed; detail in the draft named. Q9 is the release
line of "Current development" above.

- [ ] [P2] Q5: accept the list of API versions decided by
      irest:ADR-0007, D7 instead of the strict equality `API_VERSION = 1`
      (irest-glpi:SPEC-0002); default: yes, with the next version — decided
      on 2026-12-17 (irest-glpi:REF-0001, J-016): yes; to implement
- [ ] [P2] Q6: lot 6 of the i-REST rights control, signal
      the default profile of new users and the notification "Password
      initialization" (irest-glpi:SPEC-0003); default: yes — decided on
      2026-12-17 (J-017): check and warn, never change them; to implement
- [x] [P2] (decision-maker) Q7: add to `CHANGELOG.md` and to the version
      table of `README.md` the rights of the quoted services added to the
      manifest by `043d1b1` (irest-glpi:SPEC-0004); default: with the
      release 1.3.0. Done with the release 1.3.0, on 2026-12-16
- [ ] [P2] Q8: try the console command
      `plugins:irest:install` on the development master
      (irest-glpi:SPEC-0004); default: yes, test register R-021 — decided on
      2026-12-17 (J-018): yes; once it succeeds, make 1.3.0 the recommended
      version in the i-REST catalogue
- [x] [P2] (decision-maker) Q10: PHPStan and PHP-CS-Fixer, required by
      local:STD-0006 (irest-glpi:ADR-0001); default: not for now — done
      2026-12-18: `phpstan.neon.dist` (level 6, against the sources of
      GlpiDev), `.php-cs-fixer.dist.php` (PSR-12), steps `phpstan` and
      `php_cs_fixer` of `verifier.json`, run with the tools of i-REST as in
      Module-iREST; four findings of PHPStan fixed
  - Decision-maker's answer (2026-12-18, hub dashboard): yes, go ahead
- [ ] [P3] (decision-maker) Q4: balance of the bank of hours on the ticket,
      and a tile "Banks of hours" on the home page of the simplified
      interface (irest-glpi:SPEC-0001); default: yes, later
- [ ] [P3] (decision-maker) Q11: say in the development section of
      `README.md` that the `.mo` files are compiled by a Python script on
      the NAS (irest-glpi:ADR-0001); default: with the next release
- [ ] [P3] (decision-maker) Q12: write "11 (not tried yet)" in `README.md`
      until GLPI 11 is tried (irest-glpi:ADR-0001); default: with the next
      release
- [ ] [P3] Q13: show the recommended version and the
      download link given by `/status` (irest-glpi:SPEC-0002); default: yes
      — decided on 2026-12-17 (J-016): yes; to implement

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
