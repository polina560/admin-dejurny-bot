<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\UserEventLog;

use App\Models\UserEvtntLog;
use App\MoonShine\Resources\UserEventLog\Pages\UserEventLogDetailPage;
use App\MoonShine\Resources\UserEventLog\Pages\UserEventLogFormPage;
use App\MoonShine\Resources\UserEventLog\Pages\UserEventLogIndexPage;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\Laravel\Resources\ModelResource;

/**
 * @extends ModelResource<UserEvtntLog, UserEventLogIndexPage, UserEventLogFormPage, UserEventLogDetailPage>
 */
class UserEventLogResource extends ModelResource
{
    protected string $model = UserEvtntLog::class;

    protected string $title = 'Активность';

    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            UserEventLogIndexPage::class,
            UserEventLogFormPage::class,
            UserEventLogDetailPage::class,
        ];
    }
}
