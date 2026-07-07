<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Users;

use App\Models\Users;
use App\MoonShine\Resources\Users\Pages\UsersDetailPage;
use App\MoonShine\Resources\Users\Pages\UsersFormPage;
use App\MoonShine\Resources\Users\Pages\UsersIndexPage;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\Laravel\Resources\ModelResource;

/**
 * @extends ModelResource<Users, UsersIndexPage, UsersFormPage, UsersDetailPage>
 */
class UsersResource extends ModelResource
{
    protected string $model = Users::class;

    protected string $title = 'Пользователи';

    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            UsersIndexPage::class,
            UsersFormPage::class,
            UsersDetailPage::class,
        ];
    }
}
