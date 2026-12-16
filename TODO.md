# TODO — iRest for GLPI

Open points of the plugin. The plugin is not connected to the Codex hub
yet: its trials wait here until its test register is activated
(local:STD-0010, T1), then move to the register. A trial still to do
blocks neither a commit nor the next step (local:STD-0002, G8).

## Trials to do (version 1.3.0, commit `3a04788`)

Instance: GlpiDev, with the development i-REST and its workflow of quoted
services active on the GlpiDev and DoliDev connections.

- [ ] After the update of the plugin to 1.3.0, the project state "Annulé"
      exists (Setup > Dropdowns > Project states), finished, grey; a second
      update does not create a second one; an existing state "Annulé" is
      left as it is.
- [ ] Tab "Affair" of a project created by the workflow (standard
      interface): customer, documents of the affair, state of the invoice,
      one row per quote line (planned, spent, overrun, billed again,
      supplements), the row "Divers", the totals; the figures match the time
      entered in the project tasks.
- [ ] A line removed from the quote shows "(line removed)" and is greyed.
- [ ] Tab "Affair" of a project that is not the one of an affair: the
      message "This project is not the one of an affair of quoted services
      in i-REST."
- [ ] In mode push (Setup > General, tab iRest), the tab says the affairs
      are shown in mode read only.
- [ ] i-REST cannot reach GLPI: the warning "i-REST could not read the time
      spent in GLPI" and the planned time only.
- [ ] Self-service profile (simplified interface): no tab "Affair".
- [ ] Opinion: are the column headers and the help text clear to a
      technician?
