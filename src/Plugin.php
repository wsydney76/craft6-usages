<?php

namespace wsydney76\usages;

use CraftCms\Cms\Asset\Conditions\AssetCondition;
use CraftCms\Cms\Asset\Elements\Asset;
use CraftCms\Cms\Condition\Events\ConditionRulesResolving;
use CraftCms\Cms\Cp\Components\Lightswitch;
use CraftCms\Cms\Database\Table;
use CraftCms\Cms\Element\Events\ElementAttributeHtmlResolving;
use CraftCms\Cms\Element\Events\ElementTableAttributesResolving;
use CraftCms\Cms\Entry\Elements\Entry;
use CraftCms\Cms\FieldLayout\Events\FieldLayoutUIElementsResolving;
use CraftCms\Cms\FieldLayout\Events\FieldLayoutUiResolving;
use CraftCms\Cms\FieldLayout\FieldLayoutElementContext;
use CraftCms\Cms\Plugin\Plugin as BasePlugin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use wsydney76\usages\Conditions\HasUsagesConditionRule;
use wsydney76\usages\LayoutElements\Usages;

use function CraftCms\Cms\t;

class Plugin extends BasePlugin
{

    public string $schemaVersion = '1.0.0';

    public bool $hasCpSettings = false;


    public function boot(): void
    {
        Event::listen(function (ConditionRulesResolving $event): void {
            if ($event->condition instanceof AssetCondition) {
                $event->conditionRules[] = HasUsagesConditionRule::class;
            }
        });

        Event::listen(function (ElementTableAttributesResolving $event): void {
            if ($event->elementType === Asset::class) {
                $event->tableAttributes['hasUsages'] = [
                    'label' => t('Has Usages', category: '_craft6-usages'),
                ];
            }
        });

        Event::listen(function (ElementAttributeHtmlResolving $event): void {
            if ($event->attribute === 'hasUsages' && $event->element instanceof Asset) {
                $hasUsages = DB::table(Table::RELATIONS)
                    ->where('targetId', $event->element->id)
                    ->exists();

                $event->html = Lightswitch::make()
                    ->on($hasUsages)
                    ->size('small')
                    ->disabled()
                    ->buttonAttributes(['aria-label' => t('Has Usages', category: '_craft6-usages')])
                    ->toHtml();
            }
        });

        Event::listen(function(FieldLayoutUIElementsResolving $e) {
            $e->elements[] = new Usages();
        });


        Event::listen(function(FieldLayoutUiResolving $event): void {
            if (!(($event->element instanceof Entry && $event->element->section) || $event->element instanceof Asset)) {
                return;
            }

            $node = (new Usages)->uiNode(
                new FieldLayoutElementContext($event->element, $event->context),
            );

            if ($node !== null) {
                $event->ui->addTab(
                    t('Usages', category: '_craft6-usages'),
                    [$node],
                    icon: 'arrow-right-arrow-left',
                    sidebar: true,
                );
            }
        });
    }
}
