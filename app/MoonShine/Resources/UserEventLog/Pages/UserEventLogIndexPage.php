<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\UserEventLog\Pages;

use App\Models\UserEvtntLog;
use App\Models\Users;
use App\MoonShine\Resources\UserEventLog\UserEventLogResource;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\Laravel\QueryTags\QueryTag;
use MoonShine\Support\ListOf;
use MoonShine\UI\Components\Metrics\Wrapped\Metric;
use MoonShine\UI\Components\Table\TableBuilder;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\DateRange;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;
use Throwable;

/**
 * @extends IndexPage<UserEventLogResource>
 */
class UserEventLogIndexPage extends IndexPage
{
    protected bool $isLazy = true;

    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make(),
            Text::make('Имя', 'custom_name'),
            Text::make('Тип сообщения', 'event_type'),
            Textarea::make('Сообщение', 'message_content'),
            Date::make('Дата создания', 'created_at')->format('d.m.Y'),
        ];
    }

    protected function buttons(): ListOf
    {
        return parent::buttons();
    }

    /**
     * @return list<FieldContract>
     */
    protected function filters(): iterable
    {
        return [
            Select::make('Имя', 'user_id')
                ->options(
                    Users::all()->pluck('custom_name', 'id')->toArray())
                ->multiple(),
            Select::make('Тип сообщения', 'event_type')
                ->options(function () {
                    return UserEvtntLog::query()
                        ->select('event_type')
                        ->distinct()
                        ->pluck('event_type', 'event_type')
                        ->toArray();
                })
                ->nullable(),
            DateRange::make('Дата отправки', 'created_at')
                ->format('d.m.Y'),
        ];
    }

    /**
     * @return list<QueryTag>
     */
    protected function queryTags(): array
    {
        return [];
    }

    /**
     * @return list<Metric>
     */
    protected function metrics(): array
    {
        return [];
    }

    /**
     * @param  TableBuilder  $component
     * @return TableBuilder
     */
    protected function modifyListComponent(ComponentContract $component): ComponentContract
    {
        return $component;
    }

    /**
     * @return list<ComponentContract>
     *
     * @throws Throwable
     */
    protected function topLayer(): array
    {
        return [
            ...parent::topLayer(),
        ];
    }

    /**
     * @return list<ComponentContract>
     *
     * @throws Throwable
     */
    protected function mainLayer(): array
    {
        return [
            ...parent::mainLayer(),
        ];
    }

    /**
     * @return list<ComponentContract>
     *
     * @throws Throwable
     */
    protected function bottomLayer(): array
    {
        return [
            ...parent::bottomLayer(),
        ];
    }
}
