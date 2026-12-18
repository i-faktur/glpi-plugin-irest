<?php

/**
 * Dolibarr for GLPI (i-REST): companion plugin of the i-REST application.
 *
 * @copyright 2026 I-Motion SARL
 * @license   GPL-3.0-or-later, see the LICENSE file
 * @link      https://www.i-motion.fr
 */

// Coding standard of the plugin: PSR-12 (local:STD-0006, P13), step "php_cs_fixer" of the gate
$finder = PhpCsFixer\Finder::create()
    ->in(__DIR__)
    ->exclude(['.claude', '.github', '.phpstan-cache']);

return (new PhpCsFixer\Config())
    ->setRules(['@PSR12' => true])
    ->setFinder($finder)
    ->setUnsupportedPhpVersionAllowed(true);
