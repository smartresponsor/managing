<?php

declare(strict_types=1);

namespace App\Managing\Controller\Crud\Generated;

use App\Managing\Controller\Crud\ManageContentCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use Symfony\Component\HttpKernel\Attribute\AsController;

#[AsController]
#[AdminRoute(path: '/messaging', name: 'messaging')]
final class ManageMessagingCrudController extends ManageContentCrudController
{
    public static function getEntityFqcn(): string
    {
        return \App\Messaging\Entity\Message\MessageAdminViewEntity::class;
    }

    protected static function manageIsReadOnly(): bool
    {
        return true;
    }
}
