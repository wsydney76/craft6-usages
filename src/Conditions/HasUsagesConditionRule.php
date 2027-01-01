<?php

namespace wsydney76\usages\Conditions;

use CraftCms\Cms\Condition\BaseLightswitchConditionRule;
use CraftCms\Cms\Database\Table;
use CraftCms\Cms\Element\Conditions\Contracts\ElementQueryConditionRuleInterface;
use CraftCms\Cms\Element\Queries\AssetQuery;
use CraftCms\Cms\Element\Queries\Contracts\ElementQueryInterface;
use Illuminate\Database\Query\Builder;

use function CraftCms\Cms\t;

class HasUsagesConditionRule extends BaseLightswitchConditionRule implements ElementQueryConditionRuleInterface
{
    public function getLabel(): string
    {
        return t('Has Usages', category: '_craft6-usages');
    }

    public function modifyQuery(Builder $query, ElementQueryInterface $elementQuery): void
    {
        // Changes to a relation can affect the results without changing the asset.
        if ($elementQuery instanceof AssetQuery) {
            $elementQuery->noCache();
        }

        $relations = $query->newQuery()
            ->from(Table::RELATIONS)
            ->whereColumn('targetId', 'elements.id');

        if ($this->value) {
            $query->whereExists($relations);
        } else {
            $query->whereNotExists($relations);
        }
    }
}
