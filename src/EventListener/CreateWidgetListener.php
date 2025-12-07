<?php

namespace Dvc\MultiColumnWizardBundle\EventListener;

use MenAtWork\MultiColumnWizardBundle\Event\CreateWidgetEvent;
use MenAtWork\MultiColumnWizardBundle\Contao\Widgets\MultiColumnWizard;
use Contao\Input;

class CreateWidgetListener
{
    public function onCreateWidget(CreateWidgetEvent $event): void
    {
        $dc = $event->getDcDriver();

        // Only run in Contao (non-DCG) context
        if ($dc instanceof \ContaoCommunityAlliance\DcGeneral\Contao\Compatibility\DcCompat) {
            return;
        }

        $inputName = (string) Input::post('name');
        if ('' === $inputName) {
            return;
        }

        // Base field for DCA lookup
        $lookupField = preg_replace('/\[.*$/', '', $inputName);
        if (!isset($GLOBALS['TL_DCA'][$dc->table]['fields'][$lookupField])) {
            return;
        }

        // Resolve inner column field config if applicable
        $fieldConfig = $GLOBALS['TL_DCA'][$dc->table]['fields'][$lookupField];
        if (preg_match('/^' . preg_quote($lookupField, '/') . '\[[0-9]+\]\[([^\]]+)\]$/', $inputName, $m)) {
            $subField = $m[1];
            if (isset($fieldConfig['eval']['columnFields'][$subField]) && is_array($fieldConfig['eval']['columnFields'][$subField])) {
                $fieldConfig = $fieldConfig['eval']['columnFields'][$subField];
            }
        }

        $inputType = $fieldConfig['inputType'] ?? null;
        if (!$inputType || !isset($GLOBALS['BE_FFL'][$inputType])) {
            return;
        }

        $widgetClassName = $GLOBALS['BE_FFL'][$inputType];

        /** @var MultiColumnWizard $widget */
        $widget = new $widgetClassName(
            $widgetClassName::getAttributesFromDca(
                $fieldConfig,
                $inputName,
                '',
                $lookupField,
                $dc->table,
                $dc
            )
        );

        $widget->currentRecord = $dc->id;
        $widget->activeRecord  = $dc->activeRecord;

        // Only set if not already provided by another listener
        if (!$event->getWidget() instanceof MultiColumnWizard) {
            $event->setWidget($widget);
        }
    }
}

