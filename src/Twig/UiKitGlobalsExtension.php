<?php

declare(strict_types=1);

/*
 *
 * (c) Mathis Vincent <contact@mathis-vincent.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 *
 */

namespace MathisVincent\UiKitBundle\Twig;

use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;

/**
 * Exposes the bundle configuration to the Twig layouts as a single `ui_kit` global,
 * so the templates never hardcode an asset path nor a Stimulus controller name.
 */
final class UiKitGlobalsExtension extends AbstractExtension implements GlobalsInterface
{
    public function __construct(
        private readonly string $assetPath,
        private readonly string $stimulusPrefix,
        private readonly string $baseLayout,
    ) {
    }

    /**
     * @return array{ui_kit: array{asset_path: string, stimulus_prefix: string, base_layout: string}}
     */
    public function getGlobals(): array
    {
        return [
            'ui_kit' => [
                'asset_path' => $this->assetPath,
                'stimulus_prefix' => $this->stimulusPrefix,
                'base_layout' => $this->baseLayout,
            ],
        ];
    }
}
