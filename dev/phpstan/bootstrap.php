<?php

/**
 * Dolibarr for GLPI (i-REST): companion plugin of the i-REST application.
 *
 * @copyright 2026 I-Motion SARL
 * @license   GPL-3.0-or-later, see the LICENSE file
 * @link      https://www.i-motion.fr
 */

/**
 * Autoloader of GLPI for the static analysis of the plugin (local:STD-0006, P13 and P15): the classes of GLPI and of
 * its dependencies (Guzzle, Twig, Symfony) are read from GlpiDev, next to this repository, whose sources
 * phpstan.neon.dist scans. Nothing of GLPI is started: no database, no session.
 */

require dirname(__DIR__, 3) . '/GlpiDev/vendor/autoload.php';
