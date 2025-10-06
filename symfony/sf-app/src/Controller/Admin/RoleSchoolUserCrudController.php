<?php

namespace App\Controller\Admin;

use App\Entity\RoleSchoolUser;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminCrud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;

#[AdminCrud(routePath: '/role-school-user', routeName: 'admin_role_school_user')]
class RoleSchoolUserCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return RoleSchoolUser::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            AssociationField::new('role'),
            AssociationField::new('school'),
            AssociationField::new('user'),
        ];
    }
}
