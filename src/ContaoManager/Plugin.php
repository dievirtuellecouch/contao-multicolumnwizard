<?php

namespace Dvc\MultiColumnWizardBundle\ContaoManager;

use Contao\CoreBundle\ContaoCoreBundle;
use Contao\ManagerPlugin\Bundle\BundlePluginInterface;
use Contao\ManagerPlugin\Bundle\Config\BundleConfig;
use Contao\ManagerPlugin\Bundle\Parser\ParserInterface;
use Dvc\MultiColumnWizardBundle\DvcMultiColumnWizardBundle;
use MenAtWork\MultiColumnWizardBundle\MultiColumnWizardBundle;

/**
 * Contao Manager plugin for the DVC MultiColumnWizard shim.
 * Mirrors the approach used in dvc/contao-wrapper_tags by providing
 * a BundlePlugin that can be discovered by contao/manager-plugin.
 */
class Plugin implements BundlePluginInterface
{
    public function getBundles(ParserInterface $parser): array
    {
        return [
            BundleConfig::create(DvcMultiColumnWizardBundle::class)
                ->setLoadAfter([
                    ContaoCoreBundle::class,
                    MultiColumnWizardBundle::class,
                ]),
        ];
    }
}

