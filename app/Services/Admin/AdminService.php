<?php

declare(strict_types=1);

namespace App\Services\Admin;

use App\DTOs\Admin\AdminCreateDto;
use App\DTOs\Admin\AdminListDto;
use App\DTOs\Admin\AdminUpdateDto;
use App\Exceptions\Admin\AdminCannotDeleteSelfException;
use App\Exceptions\Admin\AdminCreateFailedException;
use App\Exceptions\Admin\AdminDeleteFailedException;
use App\Exceptions\Admin\AdminEmailExistsException;
use App\Exceptions\Admin\AdminNotFoundException;
use App\Exceptions\Admin\AdminUpdateFailedException;
use App\Models\Admin;
use App\Repositories\AdminRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

final readonly class AdminService
{
    public function __construct(
        private AdminRepository $repository,
    ) {}

    public function list(AdminListDto $dto): Collection
    {
        return $this->repository->list($dto);
    }

    /**
     * @throws AdminNotFoundException
     */
    public function item(string $id): Admin
    {
        $admin = $this->repository->find($id);

        if (!$admin) {
            throw new AdminNotFoundException();
        }

        return $admin;
    }

    /**
     * @throws AdminEmailExistsException
     * @throws AdminCreateFailedException
     */
    public function create(AdminCreateDto $dto): Admin
    {
        if ($this->repository->existsByEmail($dto->email)) {
            throw new AdminEmailExistsException();
        }

        $admin = $this->repository->create($dto);

        if (!$admin) {
            throw new AdminCreateFailedException();
        }

        return $admin;
    }

    /**
     * @throws AdminNotFoundException
     * @throws AdminEmailExistsException
     * @throws AdminUpdateFailedException
     */
    public function update(string $id, AdminUpdateDto $dto): Admin
    {
        $admin = $this->item($id);

        // Проверка уникальности email при обновлении
        if ($dto->email && $dto->email !== $admin->email) {
            if ($this->repository->existsByEmail($dto->email)) {
                throw new AdminEmailExistsException();
            }
        }

        $updated = $this->repository->update($admin, $dto);

        if (!$updated) {
            throw new AdminUpdateFailedException();
        }

        return $admin->fresh();
    }

    /**
     * @throws AdminNotFoundException
     * @throws AdminCannotDeleteSelfException
     * @throws AdminDeleteFailedException
     */
    public function delete(string $id): bool
    {
        $admin = $this->item($id);

        $currentUser = Auth::guard('admin')->user();
        if ($currentUser && $currentUser->id === $admin->id) {
            throw new AdminCannotDeleteSelfException();
        }

        if ($admin->isSuperAdmin()) {
            $superAdminsCount = $this->repository->countByRole(Admin::ROLE_SUPER_ADMIN);
            if ($superAdminsCount <= 1) {
                throw new AdminDeleteFailedException('responses.admin.cannot_delete_last_super_admin');
            }
        }

        $deleted = $this->repository->delete($admin);

        if (!$deleted) {
            throw new AdminDeleteFailedException();
        }

        return $deleted;
    }

    public function findByEmail(string $email): ?Admin
    {
        return $this->repository->findByEmail($email);
    }

    public function getSuperAdmins(): Collection
    {
        return $this->repository->getSuperAdmins();
    }
}
