<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin = 'super_admin';
    case BranchManager = 'branch_manager';
    case OperationsStaff = 'operations_staff';
    case CorporateClient = 'corporate_client';
    case Franchise = 'franchise';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::BranchManager => 'Branch Manager',
            self::OperationsStaff => 'Operations Staff',
            self::CorporateClient => 'Corporate Client',
            self::Franchise => 'Franchise Partner',
        };
    }

    public function canAccessAdmin(): bool
    {
        return in_array($this, [
            self::SuperAdmin,
            self::BranchManager,
            self::OperationsStaff,
        ], true);
    }
}
