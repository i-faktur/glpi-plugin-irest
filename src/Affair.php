<?php

/**
 * Dolibarr for GLPI (i-REST): companion plugin of the i-REST application.
 *
 * @copyright 2026 I-Motion SARL
 * @license   GPL-3.0-or-later, see the LICENSE file
 * @link      https://www.i-motion.fr
 */

namespace GlpiPlugin\Irest;

use CommonGLPI;
use Glpi\Application\View\TemplateRenderer;
use Html;
use ProjectState;
use Session;
use Toolbox;

/**
 * Tab "Affair" of the GLPI projects (irest:SPEC-0013): the profitability of the affair of quoted services i-REST keeps
 * for the project, line by line (planned, spent within the package, overrun, overrun billed again, supplements), read
 * only; the decisions on the overruns are taken in Dolibarr. In mode "push", the affair is read in the document of the
 * affairs of the entity of the project or of a parent (irest:ADR-0011). Also creates, at the installation, the
 * project state "Annulé" i-REST gives to the project tasks of the lines removed from a quote.
 */
final class Affair extends CommonGLPI
{
    /** Name of the project state of the tasks of removed lines, the default of the workflow in i-REST. */
    public const CANCELLED_STATE = 'Annulé';

    /**
     * Name of the tab of a project, in the standard interface only.
     *
     * @return string
     */
    public function getTabNameForItem(CommonGLPI $item, $withtemplate = 0)
    {
        if ($item instanceof \Project && $item->getID() > 0 && Session::getCurrentInterface() === 'central') {
            return self::createTabEntry(__('Affair', 'irest'), 0, null, 'ti ti-report-money');
        }

        return '';
    }

    /**
     * Shows the profitability of the affair of the project, as i-REST computes it.
     */
    public static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0)
    {
        if (!$item instanceof \Project) {
            return false;
        }
        $affair = null;
        $error = null;
        $notAffair = false;
        try {
            $affair = self::affair(Client::fromConfig()->affair($item->getID(), HoursBanks::entitiesOf((int) $item->fields['entities_id'])));
        } catch (ClientException $exception) {
            $notAffair = $exception->reason === 'no_affair';
            $error = $notAffair ? null : $exception->userMessage();
        }
        TemplateRenderer::getInstance()->display('@irest/affair.html.twig', [
            'affair'     => $affair,
            'error'      => $error,
            'not_affair' => $notAffair,
            'ticket_url' => \Ticket::getFormURL() . '?id=',
        ]);

        return true;
    }

    /**
     * Creates the project state "Annulé" when GLPI has none of this name; an existing state is left as it is, and the
     * state is kept at the uninstallation (tasks may use it).
     */
    public static function installCancelledState(): void
    {
        if (countElementsInTable(ProjectState::getTable(), ['name' => self::CANCELLED_STATE]) > 0) {
            return;
        }
        $state = new ProjectState();
        if (!$state->add(['name' => self::CANCELLED_STATE, 'color' => '#9e9e9e', 'is_finished' => 1, 'comment' => __('Project tasks of the lines removed from a quote (i-REST, quoted services).', 'irest')])) {
            Toolbox::logInFile('irest', 'The project state "' . self::CANCELLED_STATE . '" could not be created' . "\n");
        }
    }

    /**
     * Affair of an answer of i-REST, ready to show.
     *
     * @param array<string, mixed> $answer
     *
     * @return array<string, mixed>
     */
    private static function affair(array $answer): array
    {
        $states = [
            'billed'        => __('Invoice validated: the figures no longer change', 'irest'),
            'invoice_draft' => __('Draft invoice: each billing run completes it', 'irest'),
            'no_invoice'    => __('No invoice yet: the supplements wait for it', 'irest'),
        ];
        $affair = (array) $answer['affair'];
        $lines = [];
        foreach ((array) $answer['lines'] as $line) {
            $lines[] = [
                'description' => (string) $line['description'],
                'ticket'      => (string) ($line['ticket'] ?? ''),
                'cancelled'   => (bool) $line['cancelled'],
                'planned'     => $line['planned'] === null ? '–' : self::hours($line['planned']),
                'spent'       => self::hours($line['spent']),
                'overrun'     => self::hours($line['overrun']),
                'rebilled'    => self::hours($line['rebilled']),
                'supplements' => self::hours($line['supplements']),
            ];
        }

        return [
            'customer'  => (string) ($affair['customer'] ?? ''),
            'documents' => implode(', ', array_map(static fn (array $document): string => (string) $document['ref'], (array) ($affair['documents'] ?? []))),
            'state'     => $states[(string) ($affair['state'] ?? '')] ?? $states['no_invoice'],
            'lines'     => $lines,
            'misc'      => ['ticket' => (string) ($answer['misc']['ticket'] ?? ''), 'supplements' => self::hours($answer['misc']['supplements'] ?? 0)],
            'totals'    => array_map(self::hours(...), (array) $answer['totals']),
            'time_unread' => !empty($answer['error']),
        ];
    }

    /**
     * Hours in the number format of the user.
     */
    private static function hours(mixed $hours): string
    {
        return (string) Html::formatNumber((float) $hours);
    }
}
