<?php
/**
 * Text substitution filter for Moodle.
 *
 * Este filtro permite modificar el texto mostrado en Moodle antes de renderizarlo.
 * Se puede usar, por ejemplo, para reemplazar palabras, añadir etiquetas HTML,
 * o aplicar transformaciones personalizadas.
 *
 * @package    filter_textsubstitute
 * @category   filter
 * @copyright  2025 Ramón
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace filter_textsubstitute;

defined('MOODLE_INTERNAL') || die();

/**
 * Class text_filter
 *
 * Filtro básico de ejemplo que hereda de core_filters\text_filter.
 *
 * @package    filter_textsubstitute
 */

class text_filter extends \core_filters\text_filter {
    public function filter($text, array $options = []) {
        $searchterm = 'Moodle';
        $replacewith = 'Uni-Learn';
        $text = str_replace($searchterm, $replacewith, $text);
        // Return the modified text.
        return $text;
    }
}